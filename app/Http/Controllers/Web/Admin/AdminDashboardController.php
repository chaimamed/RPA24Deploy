<?php

namespace App\Http\Controllers\Web\Admin;

use App\Enums\LicenseStatus;
use App\Enums\RequestStatus;
use App\Enums\SlotStatus;
use App\Http\Controllers\Controller;
use App\Models\AdminRequest;
use App\Models\License;
use App\Models\Pack;
use App\Models\Product;
use App\Models\Slot;
use App\Services\ShareKeyService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\LicenseLifecycleService;
use App\Models\User;
use App\Models\AppLog;
use App\Models\PcChangeRequest;
use Illuminate\Pagination\LengthAwarePaginator;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $emptyPaginator = function (string $pageName = 'page') use ($request) {
            return new LengthAwarePaginator(
                items: [],
                total: 0,
                perPage: 50,
                currentPage: (int) $request->query($pageName, 1),
                options: [
                    'path'     => $request->url(),
                    'query'    => $request->query(),
                    'pageName' => $pageName,
                ]
            );
        };

        $status = $request->query('status', 'all'); // pending|approved|rejected|canceled|all
        $type   = $request->query('type');              // buy_license|extend_license|renew_license|buy_slots|null
        $me = $request->user();
        $can = fn($k) => ($me->role === 'superadmin') || (bool) data_get($me->rights, $k, false);

        $q = AdminRequest::with(['user','product','decider'])
            ->orderByRaw("CASE status 
                WHEN 'pending' THEN 0 
                WHEN 'approved' THEN 1 
                WHEN 'rejected' THEN 2 
                WHEN 'canceled' THEN 3 
                ELSE 4 END")
            ->orderByDesc('id');

        // status filter
        if ($status !== 'all') {
            $map = [
                'pending'  => RequestStatus::Pending,
                'approved' => RequestStatus::Approved,
                'rejected' => RequestStatus::Rejected,
                'canceled' => RequestStatus::Canceled,
            ];
            $q->when(isset($map[$status]), fn($qq) => $qq->where('status', $map[$status]));
        }

        // type filter
        $q->when($type, fn($qq) => $qq->where('type', $type));

        // allowed per-page options coming from the blade selector
        $allowedPerPage = [10, 20, 30, 40];
        $normalizePerPage = function(string $key, int $fallback = 10) use ($request, $allowedPerPage) {
            $val = (int) $request->query($key, $fallback);
            return in_array($val, $allowedPerPage, true) ? $val : $fallback;
        };

        // === Requests paginate ===
        $requestsPerPage = $normalizePerPage('requests_per_page', 10);
        $requests = $can('manage_requests')
            ? $q->paginate($requestsPerPage, ['*'], 'requests_page')
            : $emptyPaginator('requests_page');

        /* users + licenses */
        if ($can('manage_users')) {
            $usersPerPage = $normalizePerPage('users_per_page', 10);

            $users = User::whereNotIn('role', ['admin','superadmin'])
                ->latest()
                ->paginate($usersPerPage, ['*'], 'users_page');

            // IMPORTANT: paginate() returns a paginator, use its underlying collection:
            $userIds = $users->getCollection()->pluck('id');
            $licenses = License::with(['product','slots.pack'])
                ->whereIn('user_id', $userIds)
                ->get()
                ->groupBy('user_id');
        } else {
            $users    = $emptyPaginator('users_page');
            $licenses = collect();
        }

        // Pack names lookup for payload previews (avoid N+1 in blade)
        $packIds = collect($requests->items())
            ->flatMap(fn($r) => array_keys($r->payload['pack_quantities'] ?? []))
            ->unique()->values();
        $packsById = Pack::whereIn('id', $packIds)->get()->keyBy('id');

        // === Logs paginate ===
        $logsPerPage = $normalizePerPage('logs_per_page', 10);
        $logs = $can('manage_logs')
            ? AppLog::with('actor')->latest()->paginate($logsPerPage, ['*'], 'logs_page')
            : $emptyPaginator('logs_page');

        // === PC Changes paginate ===
        $pcPerPage = $normalizePerPage('pcchanges_per_page', 10);
        $pcChanges = $can('manage_pc_changes')
            ? PcChangeRequest::with(['slot.license','slot.device','requester','owner'])
                ->whereIn('status',['approved','rejected','auto_approved'])
                ->latest()->paginate($pcPerPage, ['*'], 'pcchanges_page')
            : $emptyPaginator('pcchanges_page');

        $showAccounting = $can('manage_accounting');

        // === Transactions paginate ===
        $txPerPage = $normalizePerPage('transactions_per_page', 10);
        $transactions = $showAccounting
            ? \App\Models\Transaction::with(['client','product','pack'])
                ->latest('transaction_date')
                ->paginate($txPerPage, ['*'], 'transactions_page')
            : $emptyPaginator('transactions_page');

        $myPercentage = (int) data_get($me, 'partner_percentage', 0);

        return view('admin.dashboard', compact(
            'requests','status','type','packsById','users','logs','pcChanges',
            'licenses','transactions','showAccounting','myPercentage'
        ));
    }

    public function approve(Request $request, AdminRequest $adminRequest, ShareKeyService $keys, LicenseLifecycleService $lifecycle)
    {
        if ($adminRequest->status !== RequestStatus::Pending) {
            return back()->with('error','Only pending requests can be approved.');
        }

        $newMasterKeys = [];
        $txResult = DB::transaction(function () use (&$newMasterKeys, $adminRequest, $keys, $lifecycle) {
            $user    = $adminRequest->user()->lockForUpdate()->first();
            $product = $adminRequest->product()->lockForUpdate()->first();
            $paid = (int)($adminRequest->payload['total_paid_dzd'] ?? 0);

            if (!$user || !$product) {
                return back()->with('error','Invalid request (user/product missing).');
            }

            // Always have packs relation available for later loops
            $product->load('packs');

            switch ($adminRequest->type) {
                case 'buy_license':
                    // Guard: user should not already have a license for this product
                    if (License::where('user_id',$user->id)->where('product_id',$product->id)->exists()) {
                        return back()->with('error','User already has a license for this product.');
                    }

                    $months = (int)($adminRequest->payload['months'] ?? 12);
                    $start  = now();
                    $end    = (clone $start)->addMonthsNoOverflow($months)->subDay(); // <= minus one day

                    $license = License::create([
                        'user_id'    => $user->id,
                        'product_id' => $product->id,
                        'license_no' => $this->generateLicenseNo($product, $user->id),
                        'start_date' => $start,
                        'end_date'   => $end,
                        'status'     => LicenseStatus::Active,
                    ]);

                    if ($paid > 0) {
                        $license->increment('total_paid_dzd', $paid);
                    }

                    // Create slots for requested packs
                    $packs = (array)($adminRequest->payload['pack_quantities'] ?? []);
                    foreach ($packs as $packId => $qty) {
                        $qty = (int)$qty;
                        if ($qty <= 0) continue;
                        $pack = Pack::where('id',$packId)->where('product_id',$product->id)->first();
                        if (!$pack) continue;

                        for ($i=0; $i<$qty; $i++) {
                            Slot::create([
                                'license_id'    => $license->id,
                                'pack_id'       => $pack->id,
                                'owner_user_id' => $user->id,
                                'status'        => SlotStatus::Free,
                            ]);
                        }
                    }

                    // Collect newly-created master tokens (do NOT send mail inside transaction)
                    foreach ($product->packs as $p) {
                        $token = $keys->ensureShareKey($user, $p, null);
                        if ($token) {
                            // store in a place accessible after transaction — we'll push to $newMasterKeys (captured by ref)
                            $newMasterKeys[] = [
                                'user_id'    => $user->id,
                                'user_email' => $user->email,
                                'product_id' => $product->id,
                                'product_name' => $product->name,
                                'pack_id'    => $p->id,
                                'pack_name'  => $p->name,
                                'token'      => $token,
                            ];
                        }
                    }

                    $months = (int)($adminRequest->payload['months'] ?? 12);
                    $packs  = (array)($adminRequest->payload['pack_quantities'] ?? []);
                    foreach ($packs as $packId => $qty) {
                        $qty  = (int)$qty;
                        if ($qty <= 0) continue;
                        $pack = Pack::where('id',$packId)->where('product_id',$product->id)->first();
                        if (!$pack) continue;

                        $monthly = (int)$pack->price_monthly_dzd;
                        $daily   = (int) round($monthly / 30);
                        $total   = $monthly * $months * $qty;
                        try {
                            $days = (int) $end->diffInDays($start);
                        } catch (\Throwable $e) {
                            \Log::warning('Failed to compute diffInDays, defaulting to 0: '.$e->getMessage(), [
                                'start' => $start->toDateTimeString(),
                                'end' => $end->toDateTimeString(),
                            ]);
                            $days = 0;
                        }
                        $days = max(0, $days);

                        $this->addIncomeTransaction([
                            'client_id'  => $user->id,
                            'product_id' => $product->id,
                            'pack_id'    => $pack->id,
                            'quantity'   => $qty,
                            'unit_price_monthly_dzd' => $monthly,
                            'unit_price_daily_dzd'   => $daily,
                            'duration_months' => $months,
                            'duration_days'   => $days,
                            'total_amount'    => $total,
                            'description'     => "Client {$user->email} bought {$qty} slot(s) of {$pack->name} for {$product->name} (new license).",
                        ]);
                    }
                    break;

                case 'buy_slots':
                    $license = License::where('user_id',$user->id)
                        ->where('product_id',$product->id)->first();
                    if (!$license || $license->status->value !== 'active') {
                        return back()->with('error','User has no active license for this product.');
                    }

                    $packs = (array)($adminRequest->payload['pack_quantities'] ?? []);
                    foreach ($packs as $packId => $qty) {
                        $qty = (int)$qty;
                        if ($qty <= 0) continue;
                        $pack = Pack::where('id',$packId)->where('product_id',$product->id)->first();
                        if (!$pack) continue;

                        for ($i=0; $i<$qty; $i++) {
                            Slot::create([
                                'license_id'    => $license->id,
                                'pack_id'       => $pack->id,
                                'owner_user_id' => $user->id,
                                'status'        => SlotStatus::Free,
                            ]);
                        }
                    }
                    
                    if (isset($license) && $paid > 0) {
                        $license->increment('total_paid_dzd', $paid);
                    }

                    $packs = (array)($adminRequest->payload['pack_quantities'] ?? []);
                    $days  = (int)($adminRequest->payload['duration_days'] ?? 0);

                    foreach ($packs as $packId => $qty) {
                        $qty  = (int)$qty;
                        if ($qty <= 0) continue;
                        $pack = Pack::where('id',$packId)->where('product_id',$product->id)->first();
                        if (!$pack) continue;

                        $monthly = (int)$pack->price_monthly_dzd;
                        $daily   = (int) round($monthly / 30);
                        $total   = $daily * $days * $qty;

                        $this->addIncomeTransaction([
                            'client_id'  => $user->id,
                            'product_id' => $product->id,
                            'pack_id'    => $pack->id,
                            'quantity'   => $qty,
                            'unit_price_monthly_dzd' => $monthly,
                            'unit_price_daily_dzd'   => $daily,
                            'duration_months' => 0,
                            'duration_days'   => $days,
                            'total_amount'    => $total,
                            'description'     => "Client {$user->email} bought {$qty} slot(s) of {$pack->name} for {$product->name} (prorated {$days} days).",
                        ]);
                    }

                    // Note: share keys are created during license approval; do not create/send mails here.
                    break;

                case 'extend_license':
                    $months  = (int)($adminRequest->payload['months'] ?? 12);
                    $license = License::where('user_id',$user->id)->where('product_id',$product->id)->first();
                    if (!$license || $license->status->value !== 'active') {
                        return back()->with('error','Only active licenses can be extended.');
                    }

                    // Apply mode: now or on_expiry
                    $applyMode = (string)($adminRequest->payload['apply_mode'] ?? 'now');

                    if ($applyMode === 'on_expiry') {
                        // Schedule the change for the moment the license expires
                        \App\Models\LicenseScheduledChange::create([
                            'license_id' => $license->id,
                            'apply_at'   => \Carbon\Carbon::parse($license->end_date)->endOfDay(),
                            'payload'    => [
                                'months'          => $months,
                                'pack_quantities' => (array)($adminRequest->payload['pack_quantities'] ?? []),
                                'total_paid_dzd'  => (int)($adminRequest->payload['total_paid_dzd'] ?? 0),
                                'delete_slot_ids' => (array)($adminRequest->payload['delete_slot_ids'] ?? []),
                                'source_request'  => $adminRequest->id,
                            ],
                        ]);
                        break;
                    }

                    // Apply NOW:
                    // 1) bump end_date
                    $license->end_date = \Carbon\Carbon::parse($license->end_date)->addMonthsNoOverflow($months);
                    $license->save();

                    // reset total paid for the new period to THIS payment only
                    $license->total_paid_dzd = max(0, (int)$paid);
                    $license->save();

                    // 2) resize per pack WITHOUT resetting existing slots
                    $desired = (array)($adminRequest->payload['pack_quantities'] ?? []);
                    $deletes = (array)($adminRequest->payload['delete_slot_ids'] ?? []);

                    foreach ($product->packs as $pk) {
                        $want = (int)($desired[$pk->id] ?? 0);
                        $have = Slot::where('license_id',$license->id)->where('pack_id',$pk->id)->count();

                        if ($want === $have) {
                            continue; // leave everything as-is
                        }

                        if ($want > $have) {
                            $toCreate = $want - $have;
                            for ($i=0; $i<$toCreate; $i++) {
                                Slot::create([
                                    'license_id'    => $license->id,
                                    'pack_id'       => $pk->id,
                                    'owner_user_id' => $user->id,
                                    'status'        => SlotStatus::Free,
                                ]);
                            }
                        } else { // want < have
                            $toDelete    = $have - $want;
                            $idsFromUser = array_map('intval', (array)($deletes[$pk->id] ?? []));

                            // keep only IDs that belong to this license + pack
                            $validIds = Slot::where('license_id',$license->id)
                                ->where('pack_id',$pk->id)
                                ->whereIn('id', $idsFromUser)
                                ->pluck('id')
                                ->all();

                            if (!empty($validIds)) {
                                // delete exactly what the user picked (intersection), even if fewer than $toDelete
                                Slot::whereIn('id', $validIds)->delete();

                                if (count($validIds) < $toDelete) {
                                    \log_event('admin.approval.delete_ids_incomplete', [
                                        'license_id'   => $license->id,
                                        'pack_id'      => $pk->id,
                                        'wanted_drop'  => $toDelete,
                                        'deleted'      => count($validIds),
                                    ]);
                                }
                            } else {
                                \log_event('admin.approval.delete_ids_missing', [
                                    'license_id'   => $license->id,
                                    'pack_id'      => $pk->id,
                                    'wanted_drop'  => $toDelete,
                                    'provided'     => $idsFromUser,
                                ]);
                                // do NOT fail
                            }
                        }
                    }

                    $packs = (array)($adminRequest->payload['pack_quantities'] ?? []);
                    $remDays = (int)($adminRequest->payload['remaining_days'] ?? 0);

                    foreach ($packs as $packId => $qty) {
                        $qty  = (int)$qty;
                        if ($qty < 0) continue; // qty can be 0 if a pack is not used
                        $pack = Pack::where('id',$packId)->where('product_id',$product->id)->first();
                        if (!$pack) continue;

                        $monthly = (int)$pack->price_monthly_dzd;
                        $daily   = (int) round($monthly / 30);
                        $total   = ($monthly * $months + $daily * $remDays) * $qty;

                        $this->addIncomeTransaction([
                            'client_id'  => $user->id,
                            'product_id' => $product->id,
                            'pack_id'    => $pack->id,
                            'quantity'   => $qty,
                            'unit_price_monthly_dzd' => $monthly,
                            'unit_price_daily_dzd'   => $daily,
                            'duration_months' => $months,
                            'duration_days'   => $remDays,
                            'total_amount'    => $total,
                            'description'     => "Client {$user->email} extended {$qty} slot(s) of {$pack->name} for {$product->name} ({$months} mo + {$remDays} d).",
                        ]);
                    }
                    break;

                case 'renew_license':
                    $months  = (int)($adminRequest->payload['months'] ?? 12);
                    $license = License::where('user_id',$user->id)->where('product_id',$product->id)->first();
                    if (!$license) {
                        return back()->with('error','No license exists to renew.');
                    }

                    // New period starts now
                    $start = now()->startOfDay();
                    $end   = $start->copy()->addMonthsNoOverflow($months)->subDay();
                    $license->start_date = $start;
                    $license->end_date   = $end;
                    $license->status     = LicenseStatus::Active;
                    // reset total paid to THIS renewal only
                    $license->total_paid_dzd = max(0, (int)$paid);
                    $license->save();

                    // Unblock/restore previous statuses if it was expired/blocked
                    $lifecycle->restoreBlockedSlots($license);

                    // Resize per pack (no mass reset)
                    $desired = (array)($adminRequest->payload['pack_quantities'] ?? []);
                    $deletes = (array)($adminRequest->payload['delete_slot_ids'] ?? []);

                    foreach ($product->packs as $pk) {
                        $want = (int)($desired[$pk->id] ?? 0);
                        $have = Slot::where('license_id',$license->id)->where('pack_id',$pk->id)->count();

                        if ($want === $have) continue;

                        if ($want > $have) {
                            $toCreate = $want - $have;
                            for ($i=0; $i<$toCreate; $i++) {
                                Slot::create([
                                    'license_id'    => $license->id,
                                    'pack_id'       => $pk->id,
                                    'owner_user_id' => $user->id,
                                    'status'        => SlotStatus::Free,
                                ]);
                            }
                        } else { // want < have
                            $toDelete    = $have - $want;
                            $idsFromUser = array_map('intval', (array)($deletes[$pk->id] ?? []));

                            // keep only IDs that belong to this license + pack
                            $validIds = Slot::where('license_id',$license->id)
                                ->where('pack_id',$pk->id)
                                ->whereIn('id', $idsFromUser)
                                ->pluck('id')
                                ->all();

                            if (!empty($validIds)) {
                                // delete exactly what the user picked (intersection), even if fewer than $toDelete
                                Slot::whereIn('id', $validIds)->delete();

                                if (count($validIds) < $toDelete) {
                                    \log_event('admin.approval.delete_ids_incomplete', [
                                        'license_id'   => $license->id,
                                        'pack_id'      => $pk->id,
                                        'wanted_drop'  => $toDelete,
                                        'deleted'      => count($validIds),
                                    ]);
                                }
                            } else {
                                \log_event('admin.approval.delete_ids_missing', [
                                    'license_id'   => $license->id,
                                    'pack_id'      => $pk->id,
                                    'wanted_drop'  => $toDelete,
                                    'provided'     => $idsFromUser,
                                ]);
                                // do NOT fail
                            }
                        }
                    }

                    $packs = (array)($adminRequest->payload['pack_quantities'] ?? []);
                    foreach ($packs as $packId => $qty) {
                        $qty  = (int)$qty;
                        if ($qty < 0) continue;
                        $pack = Pack::where('id',$packId)->where('product_id',$product->id)->first();
                        if (!$pack) continue;

                        $monthly = (int)$pack->price_monthly_dzd;
                        $daily   = (int) round($monthly / 30);
                        $total   = $monthly * $months * $qty;
                        $days    = $end->diffInDays($start); // real calendar days (e.g. 364)

                        $this->addIncomeTransaction([
                            'client_id'  => $user->id,
                            'product_id' => $product->id,
                            'pack_id'    => $pack->id,
                            'quantity'   => $qty,
                            'unit_price_monthly_dzd' => $monthly,
                            'unit_price_daily_dzd'   => $daily,
                            'duration_months' => $months,
                            'duration_days'   => $days,
                            'total_amount'    => $total,
                            'description'     => "Client {$user->email} renewed {$qty} slot(s) of {$pack->name} for {$product->name} ({$months} mo).",
                        ]);
                    }
                    break;

                default:
                    return back()->with('error','Unknown request type.');
            }

            // Mark the request as approved
            $adminRequest->status     = RequestStatus::Approved;
            $adminRequest->decided_at = now();
            $adminRequest->decided_by_admin_id = auth()->id();
            $adminRequest->save();

            \log_event('admin.request.approve', [
                'admin_id'   => auth()->id(),
                'request_id' => $adminRequest->id,
                // Works whether $adminRequest->type is an enum or a plain string
                'type'       => ($adminRequest->type instanceof \BackedEnum) ? $adminRequest->type->value : (string)$adminRequest->type,
                'user_id'    => $adminRequest->user_id,
            ]);
            // Return the response from inside the transaction so early 'return back()->with(...)'
            // inside the closure will behave as before.
            return back()->with('success','Request approved.');
        });

        // After commit: queue/send the master key emails (do not fail approval if mail errors)
        foreach ($newMasterKeys as $k) {
            try {
                \Mail::to($k['user_email'])->queue(
                    new \App\Mail\NotificationMail(
                        "Your master key for {$k['pack_name']}",
                        "Master key — {$k['pack_name']}",
                        [
                            "Here is your master key for the \"{$k['pack_name']}\" pack of the \"{$k['product_name']}\" product:",
                            $k['token'],
                            "",
                            "If you want to offer a seat to someone, forward this email and they can paste the master key in their dashboard to request a slot."
                        ],
                        'Open dashboard',
                        route('dashboard')
                    )
                );
            } catch (\Throwable $e) {
                \Log::warning('Failed to queue master key email', [
                    'user_id'    => $k['user_id'] ?? null,
                    'user_email' => $k['user_email'] ?? null,
                    'product_id' => $k['product_id'] ?? null,
                    'pack_id'    => $k['pack_id'] ?? null,
                    'error'      => $e->getMessage(),
                ]);
            }
        }

        return $txResult ?? back()->with('success','Request approved.');

    }

    public function reject(Request $request, AdminRequest $adminRequest)
    {
        if ($adminRequest->status !== RequestStatus::Pending) {
            return back()->with('error','Only pending requests can be rejected.');
        }

        $data = $request->validate([
            'reason' => ['required','string','max:2000'],
        ]);

        // store reason inside payload
        $payload = (array)($adminRequest->payload ?? []);
        $payload['decision_reason'] = $data['reason'];
        $adminRequest->payload = $payload;

        $adminRequest->status     = RequestStatus::Rejected;
        $adminRequest->decided_at = now();
        $adminRequest->decided_by_admin_id = auth()->id();
        $adminRequest->save();

        \log_event('admin.request.reject', [
            'admin_id'   => auth()->id(),
            'request_id' => $adminRequest->id,
            'type'       => ($adminRequest->type instanceof \BackedEnum) ? $adminRequest->type->value : (string)$adminRequest->type,
            'user_id'    => $adminRequest->user_id,
            'reason'     => $data['reason'],
        ]);

        $typeValue = $adminRequest->type instanceof \BackedEnum
            ? $adminRequest->type->value
            : (string) $adminRequest->type;

        $typeHuman = str_replace('_',' ', $typeValue);

        try {
            \Mail::to($adminRequest->user)->queue(
                new \App\Mail\NotificationMail(
                    'Request rejected',
                    'Your request was rejected',
                    [
                        'Type: '.$typeHuman,
                        'Request ID: '.$adminRequest->id,
                        'Reason: '.$data['reason'],
                    ],
                    'Open dashboard',
                    route('admin.dashboard')
                )
            );
        } catch (\Throwable $e) {
            \Log::warning('Mail queue failed for admin.request.reject: '.$e->getMessage(), [
                'request_id' => $adminRequest->id,
                'user_id' => $adminRequest->user_id,
            ]);
            // do NOT fail the request flow; notify admins via logs or other channel
        }

        \App\Models\UserNotification::create([
            'user_id' => $adminRequest->user_id,
            'type'    => 'request_rejected',
            'payload' => [
                'request_id'   => $adminRequest->id,
                'request_type' => $typeHuman, // "buy license" / "renew license" / ...
                'reason'       => $data['reason'],
            ],
        ]);

        return back()->with('success','Request rejected.');
    }

    private function generateLicenseNo(Product $product, int $userId): string
    {
        $prefix = strtoupper(substr($product->slug ?? $product->name, 0, 3));
        return $prefix . '-' . str_pad((string)$userId, 5, '0', STR_PAD_LEFT);
    }

    private function addIncomeTransaction(array $attrs): void
    {
        \App\Models\Transaction::create([
            'client_id'   => $attrs['client_id'],
            'admin_id'    => auth()->id(),
            'product_id'  => $attrs['product_id'] ?? null,
            'pack_id'     => $attrs['pack_id'] ?? null,
            'type'        => 'income',
            'quantity'    => $attrs['quantity'] ?? null,
            'unit_price_monthly_dzd' => $attrs['unit_price_monthly_dzd'] ?? null,
            'unit_price_daily_dzd'   => $attrs['unit_price_daily_dzd'] ?? null,
            'duration_months'        => $attrs['duration_months'] ?? null,
            'duration_days'          => $attrs['duration_days'] ?? null,
            'total_amount'           => $attrs['total_amount'] ?? 0,
            'expense_category'       => null,
            'description'            => $attrs['description'] ?? null,
            'transaction_date'       => now(),
        ]);
    }

    public function storeExpense(Request $request)
    {
        $me = $request->user();
        $can = ($me->role === 'superadmin') || (bool) data_get($me->rights, 'manage_expenses', false);
        if (!$can) return back()->with('error','Not allowed.');

        $data = $request->validate([
            'total_amount'     => ['required','integer','min:0'],
            'expense_category' => ['required','string','max:255'],
            'description'      => ['nullable','string','max:2000'],
        ]);

        \App\Models\Transaction::create([
            'client_id'  => null,
            'admin_id'   => $me->id,
            'product_id' => null,
            'pack_id'    => null,
            'type'       => 'expense',
            'quantity'   => null,
            'unit_price_monthly_dzd' => null,
            'unit_price_daily_dzd'   => null,
            'duration_months' => null,
            'duration_days'   => null,
            'total_amount'    => $data['total_amount'],
            'expense_category'=> $data['expense_category'],
            'description'     => $data['description'] ?? null,
            'transaction_date'=> now(),
        ]);

        return back()->with('success','Expense recorded.');
    }
}