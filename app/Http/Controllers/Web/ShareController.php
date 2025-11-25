<?php

namespace App\Http\Controllers\Web;

use App\Enums\RequestStatus;
use App\Enums\SlotStatus;
use App\Http\Controllers\Controller;
use App\Models\License;
use App\Models\Pack;
use App\Models\ShareKey;
use App\Models\ShareRequest;
use App\Models\Slot;
use App\Services\ShareKeyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShareController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // 1) Find packs where this user owns at least one slot
        $packs = \App\Models\Pack::whereHas('slots', function ($q) use ($user) {
            $q->where('owner_user_id', $user->id);
        })
        ->with('product')
        ->get();

        // 2) Ensure a ShareKey row exists for each of those packs (no plaintext leak)
        $svc = app(\App\Services\ShareKeyService::class);
        foreach ($packs as $pack) {
            // creates share_keys row if missing; returns null if already exists
            $svc->ensureShareKey($user, $pack, null);
        }

        // 3) Re-load with key info (uses_count, revoked_at) to show status in the view
        $packs = \App\Models\Pack::whereIn('id', $packs->pluck('id'))
            ->with(['product', 'shareKeys' => function ($q) use ($user) {
                $q->where('owner_user_id', $user->id)
                ->orderByDesc('id')
                ->limit(1);
            }])
            ->get();

        return view('share.index', compact('packs'));
    }

    public function rotate(Request $request, Pack $pack, ShareKeyService $svc)
    {
        $data = $request->validate([
            'max_uses' => ['nullable','integer','min:1','max:1000'],
        ]);

        // same ownership check
        $owns = Slot::where('owner_user_id', $request->user()->id)
            ->where('pack_id', $pack->id)->exists();
        if (!$owns) return back()->with('error','You do not own this pack.');

        $token = $svc->rotate($request->user()->id, $pack->product_id, $pack->id, $data['max_uses'] ?? null);
        \log_event('share.key.rotate', [
            'owner_id' => $request->user()->id,
            'pack_id'  => $pack->id,
            'max_uses' => $data['max_uses'] ?? null,
        ]);

        return back()->with('show_token', [
            'pack_name' => $pack->name,
            'token' => $token,
        ]);
    }

    public function revoke(Request $request, Pack $pack)
    {
        $key = ShareKey::where([
            'owner_user_id' => $request->user()->id,
            'product_id'    => $pack->product_id,
            'pack_id'       => $pack->id,
        ])->first();

        if (!$key) return back()->with('error','No key found for this pack.');

        $key->revoked_at = now();
        $key->save();

        // auto-reject pending
        ShareRequest::where('share_key_id', $key->id)
            ->where('status', RequestStatus::Pending)
            ->update([
                'status'           => RequestStatus::Rejected,
                'decided_at'       => now(),
                'decided_by_owner' => $request->user()->id,
                'updated_at'       => now(),
            ]);
        \log_event('share.key.revoke', ['owner_id'=>$request->user()->id, 'pack_id'=>$pack->id]);
        return back()->with('success','Key revoked.');
    }

    public function approve(Request $request, ShareRequest $shareRequest)
    {
        $ownerId = $request->user()->id;
        if ($shareRequest->shareKey->owner_user_id !== $ownerId || $shareRequest->status !== RequestStatus::Pending) {
            return back()->with('error','Invalid request.');
        }

        return DB::transaction(function () use ($shareRequest, $ownerId) {
            $sk = ShareKey::whereKey($shareRequest->share_key_id)->lockForUpdate()->first();
            if (!$sk || $sk->revoked_at) return back()->with('error','Key revoked.');

            if (!is_null($sk->max_uses) && $sk->uses_count >= $sk->max_uses) {
                return back()->with('error','Key has reached max uses.');
            }

            $license = License::where('user_id', $ownerId)->where('product_id', $sk->product_id)->first();
            if (!$license || $license->status->value !== 'active') return back()->with('error','License not active.');

            $slot = Slot::where('license_id',$license->id)->where('pack_id',$sk->pack_id)
                ->where('owner_user_id',$ownerId)->whereNull('assignee_user_id')
                ->where('status','free')->lockForUpdate()->first();

            if (!$slot) return back()->with('error','No free slots.');

            $slot->assignee_user_id = $shareRequest->requester_user_id;
            $slot->status = SlotStatus::Assigned;
            $slot->save();

            $shareRequest->status = RequestStatus::Approved;
            $shareRequest->decided_at = now();
            $shareRequest->decided_by_owner = $ownerId;
            $shareRequest->save();
            \log_event('share.request.approve', [
                'request_id' => $shareRequest->id,
                'owner_id'   => $ownerId,
                'slot_id'    => $slot->id,
            ]);

            $sk->uses_count += 1;
            if (!is_null($sk->max_uses) && $sk->uses_count >= $sk->max_uses) {
                $sk->revoked_at = now();
            }
            $sk->save();

            return back()->with('success','Approved.');
        });
    }

    public function reject(Request $request, \App\Models\ShareRequest $shareRequest)
    {
        // Guard: only owner of the key can reject & must be pending
        if (
            (int)$shareRequest->shareKey->owner_user_id !== (int)$request->user()->id ||
            $shareRequest->status !== RequestStatus::Pending
        ) {
            return back()->with('error','Invalid request.');
        }

        $data = $request->validate([
            'reason' => ['required','string','max:2000'],
        ]);

        $shareRequest->status = \App\Enums\RequestStatus::Rejected;
        // Optional: store reason if you have a column
        // $shareRequest->decision_reason = $data['reason'];
        $shareRequest->save();

        // notify requester
        \Mail::to($shareRequest->requester)->queue(
            new \App\Mail\NotificationMail(
                'Slot request rejected',
                'Your slot request was rejected',
                [
                    'Product: '.$shareRequest->shareKey->pack->product->name,
                    'Pack: '.$shareRequest->shareKey->pack->name,
                    'Reason: '.$data['reason'],
                ],
                'Open dashboard',
                route('dashboard')
            )
        );

        return back()->with('success','Request rejected.');
    }

    public function reclaim(Request $request, Slot $slot)
    {
        if ($slot->owner_user_id !== $request->user()->id) {
            return back()->with('error','Not your slot.');
        }
        if ($slot->status->value !== 'assigned') {
            return back()->with('error','Slot not assigned.');
        }

        $slot->assignee_user_id = null;
        $slot->status = SlotStatus::Free;
        $slot->save();
        \log_event('slot.reclaim', ['slot_id'=>$slot->id, 'owner_id'=>$request->user()->id]);

        return back()->with('success','Slot reclaimed.');
    }

    public function revokeSlot(\Illuminate\Http\Request $request, \App\Models\Slot $slot)
    {
        $ownerId = $request->user()->id;

        // Only the owner of the slot can revoke it
        if ((int)$slot->owner_user_id !== (int)$ownerId) {
            return back()->with('error', 'You are not the owner of this slot.');
        }

        // Free the slot completely
        $slot->assignee_user_id = null;
        $slot->device_id = null;
        $slot->activated_at = null;
        $slot->status = \App\Enums\SlotStatus::Free; // ensure this enum value exists as "free"
        $slot->save();
        \log_event('slot.revoke', ['slot_id'=>$slot->id, 'owner_id'=>$ownerId]);

        return back()->with('success', "Slot #{$slot->id} was revoked and is now free.");
    }

    public function submitKey(Request $request)
    {
        $data = $request->validate([
            'token' => ['required','string','min:10'],
        ]);

        $hash = hash('sha256', $data['token']);
        $key  = \App\Models\ShareKey::where('token_hash', $hash)
                ->whereNull('revoked_at')->first();

        if (!$key) {
            return back()->with('error','Invalid or revoked master key.');
        }
        if ($key->owner_user_id === $request->user()->id) {
            return back()->with('error','You cannot request your own key.');
        }

        // Optional: short-circuit if no free slots for that owner/pack right now
        $ownerLicense = \App\Models\License::where('user_id', $key->owner_user_id)
            ->where('product_id', $key->product_id)->first();

        if (!$ownerLicense || $ownerLicense->status->value !== 'active') {
            return back()->with('error','Owner license is not active.');
        }

        $hasFree = \App\Models\Slot::where('license_id',$ownerLicense->id)
            ->where('pack_id',$key->pack_id)
            ->where('owner_user_id',$key->owner_user_id)
            ->whereNull('assignee_user_id')
            ->where('status','free')->exists();

        if (!$hasFree) {
            return back()->with('error','No free slots available for this pack right now.');
        }

        // Prevent duplicate pending
        $dup = \App\Models\ShareRequest::where('requester_user_id', $request->user()->id)
            ->where('share_key_id', $key->id)
            ->where('status', \App\Enums\RequestStatus::Pending)->exists();

        if ($dup) {
            return back()->with('error','A request is already pending for this key.');
        }

        \App\Models\ShareRequest::create([
            'requester_user_id' => $request->user()->id,
            'share_key_id'      => $key->id,
            'status'            => \App\Enums\RequestStatus::Pending,
        ]);
        \log_event('share.request.submit', [
            'requester_id' => $request->user()->id,
            'share_key_id' => $key->id,
            'pack_id'      => $key->pack_id,
            'owner_id'     => $key->owner_user_id,
        ]);

        return back()->with('success','Request sent to the owner.');
    }

    public function assignMe(Request $request, \App\Models\Slot $slot)
    {
        if ($slot->owner_user_id !== $request->user()->id) {
            return back()->with('error','Not your slot.');
        }
        if ($slot->status->value !== 'free' || $slot->assignee_user_id) {
            return back()->with('error','Only free slots can be assigned to you.');
        }

        $slot->assignee_user_id = $request->user()->id;
        $slot->status = \App\Enums\SlotStatus::Assigned;
        $slot->save();
        \log_event('slot.assignMe', ['slot_id'=>$slot->id,'owner_id'=>$slot->owner_user_id,'assignee_id'=>$request->user()->id]);
        return back()->with('success','Slot assigned to you.');
    }
    public function cancel(Request $request, ShareRequest $shareRequest)
    {
        if ((int)$shareRequest->requester_user_id !== (int)$request->user()->id) {
            return back()->with('error', 'Not your request.');
        }
        if ($shareRequest->status !== RequestStatus::Pending) {
            return back()->with('error', 'Only pending requests can be canceled.');
        }

        $shareRequest->status = RequestStatus::Canceled;
        $shareRequest->decided_at = now();       // keep timeline consistent
        $shareRequest->decided_by_owner = null;  // requester canceled, not owner
        $shareRequest->save();

        return back()->with('success', 'Request canceled.');
    }
}