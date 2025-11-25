<?php

namespace App\Http\Controllers\Web;

use App\Enums\LicenseStatus;
use App\Http\Controllers\Controller;
use App\Models\License;
use App\Models\Product;
use App\Models\Slot;
use Illuminate\Http\Request;
use App\Models\ShareKey;
use App\Models\AdminRequest;
use App\Services\ShareKeyService;
use App\Enums\RequestStatus;
use App\Models\LicenseScheduledChange;
use App\Services\LicenseLifecycleService;
use Illuminate\Support\Facades\DB;


class UserDashboardController extends Controller
{
    public function index(\Illuminate\Http\Request $request, LicenseLifecycleService $lifecycle)
    {
        $user = $request->user();
        $licenses = License::with(['product','slots.pack'])
                ->where('user_id', $user->id)
                ->orderBy('product_id')
                ->get();
         // Try to apply on-expiry changes (if end date already passed)
        foreach ($licenses as $lic) {
            $lifecycle->ensureFreshStatus($lic);
            $lifecycle->maybeApplyOnExpiry($lic);
        }

        $pendingChanges = LicenseScheduledChange::whereNull('applied_at')
            ->whereIn('license_id', $licenses->pluck('id'))
            ->get()
            ->groupBy('license_id');

        $svc  = app(\App\Services\ShareKeyService::class);

        // incoming filters (GET ?product=...&pack=...)
        $productFilter = $request->query('product', 'all'); // "all" | product id | product slug
        $packFilter    = $request->query('pack');           // pack id

        // Figure the product ids to include
        $productIds = \App\Models\Product::query()
            ->when($productFilter !== 'all', function ($q) use ($productFilter) {
                if (is_numeric($productFilter)) {
                    $q->where('id', (int)$productFilter);
                } else {
                    $q->where('slug', $productFilter);
                }
            })
            ->pluck('id');

        // Build products list (only filtered)
        $products = \App\Models\Product::with(['packs.modules'])
            ->whereIn('id', $productIds)
            ->get()
            ->map(function ($product) use ($user, $svc, $packFilter, $pendingChanges) {
                $license = \App\Models\License::where('user_id', $user->id)
                    ->where('product_id', $product->id)
                    ->first();

                $panel = null;
                $packSummaries = [];

                $pendingExtend = \App\Models\AdminRequest::where([
                        'user_id'    => $user->id,
                        'product_id' => $product->id,
                        'type'       => 'extend_license',
                    ])->where('status', \App\Enums\RequestStatus::Pending)->latest()->first();

                $pendingRenew = \App\Models\AdminRequest::where([
                        'user_id'    => $user->id,
                        'product_id' => $product->id,
                        'type'       => 'renew_license',
                    ])->where('status', \App\Enums\RequestStatus::Pending)->latest()->first();

                // pending requests (unchanged)
                $pendingBuyLicense = \App\Models\AdminRequest::where([
                        'user_id'    => $user->id,
                        'product_id' => $product->id,
                        'type'       => 'buy_license',
                    ])->where('status', \App\Enums\RequestStatus::Pending)->latest()->first();

                $pendingBuySlots = \App\Models\AdminRequest::where([
                        'user_id'    => $user->id,
                        'product_id' => $product->id,
                        'type'       => 'buy_slots',
                    ])->where('status', \App\Enums\RequestStatus::Pending)->latest()->first();

                if ($license) {
                    // banner (unchanged)
                    $daysToEnd = now()->diffInDays($license->end_date, false);
                    $banner = null;
                    if ($license->status->value === 'active' && $daysToEnd <= 30 && $daysToEnd >= 0) {
                        $banner = ['type' => 'expiring', 'text' => "Your license will expire on {$license->end_date->format('Y-m-d')}"];
                    } elseif ($license->status->value === 'expired') {
                        $banner = ['type' => 'expired', 'text' => "Your license expired on {$license->end_date->format('Y-m-d')}"];
                    }

                    // Do NOT create share keys during every page view — keys are created at admin approval or via CLI tools.
                    // If you want lazy-creation here, be careful NOT to send emails from page loads.

                    // slot counts by pack (only for this license)
                    $counts = \DB::table('slots')
                        ->select('pack_id', 'status', \DB::raw('COUNT(*) as c'))
                        ->where('license_id', $license->id)
                        ->groupBy('pack_id', 'status')
                        ->get()
                        ->groupBy('pack_id');

                    $slotsForLicense = \App\Models\Slot::with(['device','assignee'])
                        ->where('license_id', $license->id)
                        ->get()
                        ->groupBy('pack_id');

                    // Summaries per pack (respect pack filter if present)
                    foreach ($product->packs as $pk) {
                        if ($packFilter && (int)$packFilter !== (int)$pk->id) continue;

                        $row = ['free'=>0,'assigned'=>0,'active'=>0,'blocked'=>0,'total'=>0];
                        foreach (($counts[$pk->id] ?? collect()) as $c) {
                            $statusKey = is_string($c->status) ? $c->status : (string) $c->status;
                            if (array_key_exists($statusKey, $row)) {
                                $row[$statusKey] = (int) $c->c;
                                $row['total']   += (int) $c->c;
                            }
                        }

                        $key = \App\Models\ShareKey::where([
                            'owner_user_id' => $user->id,
                            'product_id'    => $product->id,
                            'pack_id'       => $pk->id,
                        ])->first();

                        $packSummaries[] = [
                            'id'       => $pk->id,
                            'name'     => $pk->name,
                            'total'    => $row['total'],
                            'free'     => $row['free'],
                            'assigned' => $row['assigned'],
                            'active'   => $row['active'],
                            'blocked'  => $row['blocked'],
                            'key'      => $key?->token_plain,
                            'slots' => ($slotsForLicense[$pk->id] ?? collect())->map(function($s){
                                return [
                                    'id'                => $s->id,
                                    'status'            => (string)$s->status->value,
                                    'prev_status'       => $s->blocked_prev_status ?: (string)$s->status->value,
                                    'device'            => $s->device?->machine_name,
                                    'assignee_username' => $s->assignee?->username,
                                    'assignee_email'    => $s->assignee?->email,
                                ];
                            })->values(),
                        ];
                    }
                    // Robust days-left calculation
                    $endDate = $license->end_date ? \Carbon\Carbon::parse($license->end_date)->startOfDay() : null;
                    $remainingDays = $endDate ? max(0, now()->startOfDay()->diffInDays($endDate, false)) : 0;
                    $panel = [
                        'id' => $license->id,
                        'license_no' => $license->license_no,
                        'start_date' => $license->start_date->format('Y-m-d'),
                        'end_date'   => $license->end_date->format('Y-m-d'),
                        'status'     => $license->status->value,
                        'banner'     => $banner,
                        'days_left'  => $remainingDays, 
                        'total_paid_dzd' => (int)$license->total_paid_dzd,
                    ];
                    $hasOnExpiry = ($pendingChanges[$license->id] ?? collect())->isNotEmpty();
                } else {
                    $panel = null;
                    $hasOnExpiry = false;
                }

                return [
                    'product'             => ['id'=>$product->id,'name'=>$product->name],
                    'packs'               => $product->packs->map(fn($pk)=>['id'=>$pk->id,'name'=>$pk->name,'slug'=>$pk->slug,'desc'=>null, 'price' => (int) $pk->price_monthly_dzd,]),
                    'license'             => $panel,
                    'pack_summaries'      => $packSummaries,
                    'pending_extend'      => $pendingExtend,
                    'pending_renew'       => $pendingRenew,
                    'pending_buy_license' => $pendingBuyLicense,
                    'pending_buy_slots'   => $pendingBuySlots,
                    'has_on_expiry_change'=> $hasOnExpiry,
                ];
            });

        // Eager-load slots (respect filters)
        $slots = \App\Models\Slot::with(['device','pack.product','assignee','owner','device','license'])
            ->where(function($q) use ($user){
                $q->where('owner_user_id', $user->id)
                ->orWhere('assignee_user_id', $user->id);
            })
            ->whereHas('pack.product', function($q) use ($productIds) {
                $q->whereIn('id', $productIds);
            })
            ->when($packFilter, fn($q)=>$q->where('pack_id',(int)$packFilter))
            ->latest()
            ->withCount([
                'pcChangeRequests as my_pc_pending_count' => function($q){
                    $q->where('requester_user_id', auth()->id())->where('status','pending');
                }
            ])
            ->get();

        $rejectedNotif = \App\Models\UserNotification::where('user_id', auth()->id())
            ->where('type','request_rejected')
            ->where('is_read', false)
            ->latest()
            ->first();

        return view('dashboard.index', [
            'products'      => $products,
            'slots'         => $slots,
            'allProducts'   => \App\Models\Product::with('packs')->get(),
            'productFilter' => $productFilter,
            'packFilter'    => $packFilter,
            'incoming'      => \App\Models\ShareRequest::with(['requester','shareKey.pack.product'])
                                ->whereHas('shareKey', fn($q)=>$q->where('owner_user_id',$user->id))
                                ->where('status', \App\Enums\RequestStatus::Pending)
                                ->latest()->get(),
            'pcIncoming' => \App\Models\PcChangeRequest::with(['slot.license','slot.device','requester','owner'])
                            ->where('owner_user_id', $user->id)
                            ->where('status', 'pending')
                            ->latest()
                            ->get(),
            'outgoing' => \App\Models\ShareRequest::with(['shareKey.pack.product','shareKey.owner'])
                            ->where('requester_user_id', $user->id)
                            ->where('status', RequestStatus::Pending)   // <— only show pending here
                            ->latest()
                            ->get(),
            'ownerKeys'     => \App\Models\ShareKey::where('owner_user_id', $user->id)->pluck('token_plain', 'pack_id'),
        ], compact('licenses', 'pendingChanges', 'rejectedNotif'));
    }

}