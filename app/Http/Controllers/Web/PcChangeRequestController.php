<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\PcChangeRequest;
use App\Models\Slot;
use App\Enums\SlotStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PcChangeRequestController extends Controller
{
    // POST /pc-change/{slot}/request
    public function request(Request $request, Slot $slot)
    {
        $user = $request->user();

        if ((int)$slot->assignee_user_id !== (int)$user->id) {
            return back()->with('error', 'This slot is not assigned to you.');
        }
        if ($slot->status->value !== 'active') {
            return back()->with('error', 'Slot is not active.');
        }

        $prevCount = PcChangeRequest::where('requester_user_id', $user->id)
            ->where('slot_id', $slot->id)
            ->whereIn('status', ['approved','auto_approved','rejected'])
            ->count();

        $dev = $slot->device;
        $payload = [
            'slot_id'           => $slot->id,
            'requester_user_id' => $user->id,
            'owner_user_id'     => $slot->owner_user_id,
            'previous_changes'  => $prevCount,
            'old_device_name'   => $dev->display_name ?? $dev->machine_name ?? null,
            'old_primary_mac'   => $dev->primary_mac ?? null,
            'old_fingerprint'   => data_get($dev, 'fingerprint') ?: data_get($dev, 'extra.fp'),
        ];

        // First time → auto-approve (unbind slot immediately)
        if ($prevCount === 0) {
            DB::transaction(function() use ($slot, $payload) {
                $slot->device_id = null;
                $slot->status    = SlotStatus::Assigned;
                $slot->save();

                PcChangeRequest::create($payload + ['status' => 'auto_approved']);
            });

            return back()->with('success', 'PC change applied. You can now log in from the new PC.');
        }

        // Second or more → pending owner approval
        PcChangeRequest::create($payload + ['status' => 'pending']);
        return back()->with('success', 'PC change request sent to the owner for approval.');
    }

    // POST /pc-change/{pc}/approve
    public function approve(Request $request, PcChangeRequest $pc)
    {
        if ((int)$pc->owner_user_id !== (int)$request->user()->id) {
            return back()->with('error', 'Not your request.');
        }
        if ($pc->status !== 'pending') {
            return back()->with('error', 'Request is not pending.');
        }

        DB::transaction(function() use ($pc, $request) {
            $slot = Slot::lockForUpdate()->findOrFail($pc->slot_id);
            $slot->device_id = null;
            $slot->status    = SlotStatus::Assigned;
            $slot->save();

            $pc->status = 'approved';
            $pc->decider_user_id = $request->user()->id;
            $pc->decided_at = now();
            $pc->save();
        });

        return back()->with('success', 'PC change approved.');
    }

    // POST /pc-change/{pc}/reject
    public function reject(Request $request, PcChangeRequest $pc)
    {
        if ((int)$pc->owner_user_id !== (int)$request->user()->id) {
            return back()->with('error', 'Not your request.');
        }
        if ($pc->status !== 'pending') {
            return back()->with('error', 'Request is not pending.');
        }

        $data = $request->validate([
            'reason' => ['required','string','max:2000'],
        ]);

        $pc->status = 'rejected';
        $pc->decider_user_id = $request->user()->id;
        $pc->decided_at = now();
        $pc->decision_reason = $data['reason'];
        $pc->save();

        // Email requester
        \Mail::to($pc->requester)->queue(
            new \App\Mail\NotificationMail(
                'PC change rejected',
                'Your PC change request was rejected',
                [
                    'Slot: #'.$pc->slot_id,
                    'Reason: '.$data['reason'],
                ],
                'Open dashboard',
                route('dashboard')
            )
        );

        return back()->with('success', 'PC change rejected.');
    }

    public function cancel(Request $request, Slot $slot)
    {
        // Only the requester (assignee) can cancel their own pending request
        $pc = PcChangeRequest::where('slot_id', $slot->id)
            ->where('requester_user_id', $request->user()->id)
            ->where('status', 'pending')
            ->latest()
            ->first();

        if (!$pc) {
            return back()->with('error', 'No pending PC change request to cancel for this slot.');
        }

        $pc->status = 'canceled';
        $pc->save();

        \log_event('pcchange.canceled_by_requester', [
            'pc_id'   => $pc->id,
            'slot_id' => $slot->id,
            'user_id' => $request->user()->id,
        ]);

        return back()->with('success', 'PC change request canceled.');
    }
}