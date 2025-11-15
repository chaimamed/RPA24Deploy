<?php

namespace App\Services;

use App\Enums\LicenseStatus;
use App\Enums\SlotStatus;
use App\Models\License;
use App\Models\Slot;
use Illuminate\Support\Facades\DB;
use App\Models\LicenseScheduledChange;
use App\Models\Pack;
use Carbon\Carbon;

class LicenseLifecycleService
{
    /**
     * Mark all license slots as BLOCKED (keep device/assignee as-is).
     * Optionally store previous status into blocked_prev_status for audit.
     */
    public function blockExpiredLicense(License $license): void
    {
        Slot::where('license_id', $license->id)
            ->whereIn('status', [SlotStatus::Free, SlotStatus::Assigned, SlotStatus::Active])
            ->chunkById(200, function ($chunk) {
                foreach ($chunk as $slot) {
                    $slot->blocked_prev_status = $slot->status->value; // audit
                    $slot->status = SlotStatus::Blocked;
                    $slot->save();

                    \log_event('license.slot.blocked', [
                        'slot_id'    => $slot->id,
                        'license_id' => $slot->license_id,
                        'from'       => $slot->blocked_prev_status, // string
                    ]);

                }
            });
    }

    /**
     * On extend/renew: NEW RULE — reset all slots to FREE and clear bindings.
     */
    public function resetSlotsAfterRenewOrExtend(License $license): void
    {
        Slot::where('license_id', $license->id)
            ->chunkById(200, function ($chunk) {
                foreach ($chunk as $slot) {
                    $slot->status             = SlotStatus::Free;
                    $slot->assignee_user_id   = null;
                    $slot->device_id          = null;
                    $slot->activated_at       = null;
                    $slot->blocked_prev_status= null; // clear audit now that we reset
                    $slot->save();

                    \log_event('license.slotResetToFree', [
                        'slot_id'    => $slot->id,
                        'license_id' => $slot->license_id,
                    ]);
                }
            });
    }

    /**
     * If a license is past its end date and there is a pending scheduled change,
     * apply it immediately (once), atomically.
     *
     * Returns true if something was applied.
     */
    public function maybeApplyOnExpiry(License $license): bool
    {
        return DB::transaction(function () use ($license) {
            // Lock to avoid double-apply on concurrent requests
            $license = License::whereKey($license->id)->lockForUpdate()->first();

            // Not reached expiry yet? bail.
            $expired = Carbon::now()->greaterThanOrEqualTo(
                Carbon::parse($license->end_date)->endOfDay()
            );
            if (!$expired) return false;

            // Grab the oldest pending change (you can choose ordering)
            $change = LicenseScheduledChange::where('license_id', $license->id)
                ->whereNull('applied_at')
                ->orderBy('id')
                ->first();

            if (!$change) return false;

            $payload = (array) $change->payload;
            $months  = (int)($payload['months'] ?? 0);

            // If nothing to do, bail early
            if ($months <= 0) {
                return false;
            }

            // New period starts the day AFTER the previous end
            $oldEnd = Carbon::parse($license->end_date)->endOfDay();
            $start  = $oldEnd->copy()->addDay()->startOfDay();
            $end    = $start->copy()->addMonthsNoOverflow($months)->subDay();

            $license->start_date = $start;
            $license->end_date   = $end;

            // reset total paid to what was paid for this extend-on-expiry
            $license->total_paid_dzd = (int)($payload['total_paid_dzd'] ?? 0);

            // 2) resize per-pack WITHOUT resetting existing slots
            $desired = (array)($payload['pack_quantities'] ?? []);
            $deletes = (array)($payload['delete_slot_ids'] ?? []);
            $product = $license->product()->lockForUpdate()->first();
            $product->load('packs');

            foreach ($product->packs as $pk) {
                $want = (int)($desired[$pk->id] ?? 0);
                $have = Slot::where('license_id', $license->id)
                    ->where('pack_id', $pk->id)
                    ->count();

                if ($want === $have) continue;

                if ($want > $have) {
                    $toCreate = $want - $have;
                    for ($i = 0; $i < $toCreate; $i++) {
                        Slot::create([
                            'license_id'    => $license->id,
                            'pack_id'       => $pk->id,
                            'owner_user_id' => $license->user_id,
                            'status'        => \App\Enums\SlotStatus::Free,
                        ]);
                    }
                } else {
                    $toDelete    = $have - $want;
                    $idsFromUser = array_map('intval', (array)($deletes[$pk->id] ?? []));

                    // Keep only IDs that belong to this license + pack (status doesn’t matter)
                    $validIds = Slot::where('license_id', $license->id)
                        ->where('pack_id', $pk->id)
                        ->whereIn('id', $idsFromUser)
                        ->pluck('id')
                        ->all();

                    if (count($validIds) === 0 && $toDelete > 0) {
                        // Nothing valid was provided; skip deleting for this pack but do NOT crash.
                        \log_event('license.scheduled_change.delete_ids_missing', [
                            'license_id' => $license->id, 'pack_id' => $pk->id,
                            'want' => $want, 'have' => $have, 'provided' => $idsFromUser,
                        ]);
                    } else {
                        // Delete exactly what the user picked (intersection), even if fewer than $toDelete.
                        Slot::whereIn('id', $validIds)->delete();

                        if (count($validIds) < $toDelete) {
                            \log_event('license.scheduled_change.delete_ids_incomplete', [
                                'license_id' => $license->id, 'pack_id' => $pk->id,
                                'want' => $want, 'have' => $have,
                                'needed' => $toDelete, 'deleted' => count($validIds),
                            ]);
                        }
                    }
                }
            }

            $license->status = LicenseStatus::Active;
            $license->save();

            // restore previous slot statuses now that the license is active again
            $this->restoreBlockedSlots($license);
            // 3) (optional) account money if you choose to collect at apply-time
            // $paid = (int)($payload['total_paid_dzd'] ?? 0);
            // if ($paid > 0) $license->increment('total_paid_dzd', $paid);

            // 4) mark change as applied
            $change->applied_at = now();
            $change->save();

            \log_event('license.scheduled_change.applied', [
                'license_id' => $license->id,
                'change_id'  => $change->id,
            ]);

            return true;
        });
    }

    public function restoreBlockedSlots(License $license): void
    {
        Slot::where('license_id', $license->id)
            ->where('status', SlotStatus::Blocked)
            ->chunkById(200, function ($chunk) {
                foreach ($chunk as $slot) {
                    $prev = $slot->blocked_prev_status
                        ? SlotStatus::from($slot->blocked_prev_status)
                        : SlotStatus::Free;

                    $slot->status = $prev;
                    $slot->blocked_prev_status = null;
                    $slot->save();

                    \log_event('license.slot.unblocked', [
                        'slot_id' => $slot->id,
                        'to'      => $prev->value,
                    ]);
                }
            });
    }

    public function ensureFreshStatus(License $license): void
    {
        $now = now();
        $end = \Carbon\Carbon::parse($license->end_date)->endOfDay();

        if ($now->greaterThan($end)) {
            // Ensure status is expired
            if ($license->status !== \App\Enums\LicenseStatus::Expired) {
                $license->status = \App\Enums\LicenseStatus::Expired;
                $license->save();
            }

            // Always enforce blocking for overdue licenses
            // (idempotent: blockExpiredLicense only touches non-blocked slots)
            $this->blockExpiredLicense($license);
            return;
        }
    }
}