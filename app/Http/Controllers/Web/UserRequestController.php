<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AdminRequest;
use App\Enums\RequestStatus;
use App\Models\Pack;
use App\Models\License;
use Carbon\Carbon;
use App\Support\Pricing;

class UserRequestController extends Controller
{
    public function buyLicense(Request $request)
    {
        // Validate everything except receipt first (receipt may be optional if total == 0)
        $data = $request->validate([
            'product_id' => ['required','integer','exists:products,id'],
            'months'     => ['required','integer','min:1','max:24'],
            'packs'      => ['required','array'],
            'packs.*'    => ['nullable','integer','min:0','max:1000'],
            'comment'    => ['nullable','string','max:2000'],
        ]);

        $months = (int)$data['months'];
        $packs  = array_filter($data['packs'] ?? [], fn($n) => (int)$n > 0);
        if (empty($packs)) return back()->with('error','Please select at least one slot.');

        $packModels = Pack::whereIn('id', array_keys($packs))
            ->where('product_id', $data['product_id'])->get()->keyBy('id');

        $perMonth = 0;
        foreach ($packs as $pid => $qty) {
            $perMonth += (int)($packModels[$pid]->price_monthly_dzd ?? 0) * (int)$qty;
        }
        $total = $perMonth * $months;

        // Require receipt only when money > 0
        $path = null;
        if ($total > 0) {
            $request->validate(['receipt' => ['required','file','mimetypes:application/pdf,image/jpeg,image/png,image/webp','max:20480']]);
            $path = $request->file('receipt')->store('receipts', 'public');
        }
        $comment = trim((string)($data['comment'] ?? ''));

        AdminRequest::create([
            'user_id'    => $request->user()->id,
            'product_id' => $data['product_id'],
            'type'       => 'buy_license',
            'payload'    => [
                'months'          => $months,     // <—
                'pack_quantities' => $packs,
                'per_month_dzd'   => $perMonth,
                'total_paid_dzd'       => $total,
                'receipt_path'    => $path,
                'comment'         => $comment,
            ],
            'status'     => RequestStatus::Pending,
        ]);

        return back()->with('success','Buy license request submitted.');
    }


    public function buySlots(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required','integer','exists:products,id'],
            'packs'      => ['required','array'],
            'packs.*'    => ['nullable','integer','min:0','max:1000'],
            'comment'    => ['nullable','string','max:2000'],
        ]);

        $packs = array_filter($data['packs'] ?? [], fn($n) => (int)$n > 0);
        if (empty($packs)) return back()->with('error','Please select at least one slot.');

        $license = License::where('user_id',$request->user()->id)
                    ->where('product_id',$data['product_id'])->first();

        if (!$license) return back()->with('error','You do not have a license for this product.');

        // days left (>=0)
        $daysLeft = now()->startOfDay()->diffInDays(optional($license->end_date)->startOfDay(), false);
        $daysLeft = max(0, $daysLeft);

        // compute total = Σ(qty × daily × daysLeft)
        $packModels = Pack::whereIn('id', array_keys($packs))
                        ->where('product_id', $data['product_id'])->get()->keyBy('id');

        $total = 0;
        foreach ($packs as $pid => $qty) {
            $monthly = (int)($packModels[$pid]->price_monthly_dzd ?? 0);
            $total  += Pricing::prorateForDays($monthly, $daysLeft, 'round') * (int)$qty;
        }

        $path = null;
        if ($total > 0) {
            $request->validate(['receipt' => ['required','file','mimetypes:application/pdf,image/jpeg,image/png,image/webp','max:20480']]);
            $path = $request->file('receipt')->store('receipts', 'public');
        }
        $comment = trim((string)($data['comment'] ?? ''));

        AdminRequest::create([
            'user_id'    => $request->user()->id,
            'product_id' => $data['product_id'],
            'type'       => 'buy_slots',
            'payload'    => [
                'pack_quantities' => $packs,
                'duration_days'   => $daysLeft,  // <— show this in admin as “Duration”
                'total_paid_dzd'       => $total,
                'receipt_path'    => $path,
                'comment'         => $comment,
            ],
            'status'     => RequestStatus::Pending,
        ]);

        return back()->with('success','Buy slots request submitted.');
    }


    public function extend(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required','integer','exists:products,id'],
            'months'     => ['required','integer','min:1','max:24'],
            'packs'      => ['required','array'],
            'packs.*'    => ['nullable','integer','min:0','max:1000'],
            'comment'    => ['nullable','string','max:2000'],
            'apply_mode' => ['required','in:now,on_expiry'],
            'delete_slot_ids' => ['nullable','array'],
            'delete_slot_ids.*' => ['array'], // nested arrays by pack
        ]);

        $months = (int)$data['months'];
        $packs  = array_map('intval', $data['packs'] ?? []);

        // days left on current license
        $license = License::where('user_id',$request->user()->id)
                    ->where('product_id',$data['product_id'])->first();

        $daysLeft = $license
            ? max(0, now()->startOfDay()->diffInDays(optional($license->end_date)->startOfDay(), false))
            : 0;

        // total = months × Σ(monthly × qty) + daysLeft × Σ(daily × qty)
        $packModels = Pack::whereIn('id', array_keys($packs))
                        ->where('product_id', $data['product_id'])->get()->keyBy('id');

        $perMonth = 0; $daysPart = 0;
        foreach ($packs as $pid => $qty) {
            $monthly  = (int)($packModels[$pid]->price_monthly_dzd ?? 0);
            $q        = max(0, (int)$qty);
            $perMonth += $monthly * $q;
            $daysPart += Pricing::prorateForDays($monthly, $daysLeft, 'round') * $q;
        }
        $total = ($perMonth * $months) + $daysPart;

        $path = null;
        if ($total > 0) {
            $request->validate(['receipt' => ['required','file','mimetypes:application/pdf,image/jpeg,image/png,image/webp','max:20480']]);
            $path = $request->file('receipt')->store('receipts', 'public');
        }
        $comment = trim((string)($data['comment'] ?? ''));

        AdminRequest::create([
            'user_id'    => $request->user()->id,
            'product_id' => $data['product_id'],
            'type'       => 'extend_license',
            'payload'    => [
                'months'          => $months,
                'remaining_days'  => $daysLeft,       // <— add this
                'pack_quantities' => $packs,
                'per_month_dzd'   => $perMonth,
                'total_paid_dzd'       => $total,
                'receipt_path'    => $path,
                'comment'         => $comment,
                'apply_mode'      => $request->input('apply_mode', 'now'),
                'delete_slot_ids' => $request->input('delete_slot_ids', []),
            ],
            'status'     => RequestStatus::Pending,
        ]);

        return back()->with('success','Extend license request submitted.');
    }

    public function renew(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required','integer','exists:products,id'],
            'months'     => ['required','integer','min:1','max:24'],
            'packs'      => ['required','array'],
            'packs.*'    => ['nullable','integer','min:0','max:1000'],
            'comment'    => ['nullable','string','max:2000'],
            'delete_slot_ids' => ['nullable','array'],
            'delete_slot_ids.*' => ['array'],
        ]);

        $months = (int)$data['months'];
        $packs  = array_map('intval', $data['packs'] ?? []);

        $packModels = Pack::whereIn('id', array_keys($packs))
            ->where('product_id', $data['product_id'])->get()->keyBy('id');

        $perMonth = 0;
        foreach ($packs as $pid => $qty) {
            $price = (int)($packModels[$pid]->price_monthly_dzd ?? 0);
            $perMonth += $price * max(0, (int)$qty);
        }
        $total  = $perMonth * $months;

        $path = null;
        if ($total > 0) {
            $request->validate(['receipt' => ['required','file','mimetypes:application/pdf,image/jpeg,image/png,image/webp','max:20480']]);
            $path    = $request->file('receipt')->store('receipts', 'public');
        }
        $comment = trim((string)($data['comment'] ?? ''));

        AdminRequest::create([
            'user_id'    => $request->user()->id,
            'product_id' => $data['product_id'],
            'type'       => 'renew_license',
            'payload'    => [
                'months'          => $months,
                'pack_quantities' => $packs,
                'per_month_dzd'   => $perMonth,
                'total_paid_dzd'       => $total,
                'receipt_path'    => $path,
                'comment'         => $comment,
                'delete_slot_ids' => $request->input('delete_slot_ids', []),
            ],
            'status'     => RequestStatus::Pending,
        ]);

        return back()->with('success','Renew license request submitted.');
    }

    public function cancel(Request $request, AdminRequest $adminRequest)
    {
        if ($adminRequest->user_id !== $request->user()->id) {
            return back()->with('error','Not your request.');
        }
        if ($adminRequest->status !== RequestStatus::Pending) {
            return back()->with('error','Only pending requests can be cancelled.');
        }

        $adminRequest->status = RequestStatus::Canceled;
        $adminRequest->canceled_at = now();
        $adminRequest->save();

        return back()->with('success','Request canceled.');
    }
}