<?php

namespace App\Http\Controllers\Api;

use App\Enums\LicenseStatus;
use App\Enums\SlotStatus;
use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Models\License;
use App\Models\Slot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SlotActivationController extends Controller
{
    /**
     * Request: { machine_name?, os_version?, app_version?, cpu_hash?, macs_hash?, extra? }
     * Path: /api/slots/{slot}/activate
     * Requires: slot belongs to auth user (assignee), status=assigned, license active
     * Result: creates device row (or updates), binds slot->device_id, sets status=active
     */
    public function activate(Request $request, Slot $slot)
    {
        $data = $request->validate([
            'machine_name' => ['nullable','string','max:190'],
            'primary_mac'  => ['nullable','string','max:64'],   // NEW
            'os_version'   => ['nullable','string','max:190'],
            'app_version'  => ['nullable','string','max:190'],
            'cpu_hash'     => ['nullable','string','max:191'],
            'macs_hash'    => ['nullable','string','max:191'],
            'extra'        => ['nullable','array'],
            'extra.fp'     => ['nullable','string','max:191'],  // fingerprint
        ]);

        if ((int)$slot->assignee_user_id !== (int)$request->user()->id) {
            return response()->json(['message'=>'Not your slot.'], 403);
        }
        if ($slot->status !== SlotStatus::Assigned) {
            return response()->json(['message'=>'Slot is not assignable (already active or not assigned).'], 409);
        }
        $license = License::find($slot->license_id);
        if (!$license || $license->status !== LicenseStatus::Active) {
            return response()->json(['message'=>'License is not active.'], 409);
        }

        return DB::transaction(function () use ($slot, $data, $request) {
            // Prefer fingerprint if present; fallback to (owner + cpu_hash + macs_hash)
            $identity = [
                'fingerprint'  => $data['extra']['fp'] ?? null,
                'owner_user_id'=> $request->user()->id,
            ];

            $query = Device::query()->where('owner_user_id', $identity['owner_user_id']);
            if (!empty($identity['fingerprint'])) {
                $query->where('fingerprint', $identity['fingerprint']);
            } else {
                $query->where('cpu_hash', $data['cpu_hash'] ?? '')
                    ->where('macs_hash', $data['macs_hash'] ?? '');
            }
            $device = $query->first();

            if (!$device) {
                $device = new Device();
                $device->owner_user_id = $identity['owner_user_id'];
                $device->fingerprint   = $identity['fingerprint'];
            }

            // Persist fields
            $device->machine_name = $data['machine_name'] ?? $device->machine_name;
            $device->display_name = $device->machine_name; // if you have display_name column
            $device->primary_mac  = $data['primary_mac']   ?? $device->primary_mac;
            $device->cpu_hash     = $data['cpu_hash']      ?? $device->cpu_hash;
            $device->macs_hash    = $data['macs_hash']     ?? $device->macs_hash;
            $device->os_version   = $data['os_version']    ?? $device->os_version;
            $device->app_version  = $data['app_version']   ?? $device->app_version;

            // store extra json (keep fingerprint too)
            $extra = $device->extra ?? [];
            if (isset($data['extra']['fp'])) $extra['fp'] = $data['extra']['fp'];
            $device->extra = $extra;

            $device->save();

            // bind slot
            $slot->device_id    = $device->id;
            $slot->status       = SlotStatus::Active;
            $slot->activated_at = now();
            $slot->save();

            $slot->load(['pack.modules']);

            \log_event('slot.activate', [
                'slot_id'   => $slot->id,
                'user_id'   => $request->user()->id,
                'device_id' => $device->id,
                'machine'   => $device->machine_name,
                'fingerprint' => $device->fingerprint,
                'primary_mac' => $device->primary_mac,
            ]);

            $sign = app(\App\Services\OfflineTokenService::class)
                ->issue(env('OFFLINE_SIGNING_KID','v1'), $request->user(), $slot);

            return response()->json([
                'activated' => true,
                'slot_id'   => $slot->id,
                'pack'      => [
                    'id'   => $slot->pack->id,
                    'name' => $slot->pack->name,
                    'slug' => $slot->pack->slug ?? null,
                ],
                'modules'   => $slot->pack->modules->pluck('slug')->values(),
            ] + $sign);
        });
    }

    /**
     * Optional: on app startup, client can ping to verify still valid.
     * Request: { slot_id, cpu_hash?, macs_hash? }
     * Response: { ok:true, modules:[...] } or 403 when revoked/expired/mismatch
     */
    public function heartbeat(Request $request)
    {
        $data = $request->validate([
            'slot_id'   => ['required','integer','exists:slots,id'],
            'cpu_hash'  => ['nullable','string','max:190'],
            'macs_hash' => ['nullable','string','max:190'],
        ]);

        $slot = Slot::with(['pack.modules','license'])->findOrFail($data['slot_id']);
        if ((int)$slot->assignee_user_id !== (int)$request->user()->id) {
            return response()->json(['message'=>'Not your slot.'], 403);
        }
        if ($slot->license->status !== LicenseStatus::Active) {
            return response()->json(['message'=>'License not active.'], 403);
        }
        if ($slot->status !== SlotStatus::Active) {
            return response()->json(['message'=>'Slot not active.'], 403);
        }

        if ($slot->device) {
            if (($data['cpu_hash'] ?? null) && $slot->device->cpu_hash && $slot->device->cpu_hash !== $data['cpu_hash'])
                return response()->json(['message'=>'Device mismatch (CPU).'], 403);
            if (($data['macs_hash'] ?? null) && $slot->device->macs_hash && $slot->device->macs_hash !== $data['macs_hash'])
                return response()->json(['message'=>'Device mismatch (MACs).'], 403);
        }

        $want = $request->boolean('want_offline_token', false);
        $payload = [
            'ok'      => true,
            'slot_id' => $slot->id,
            'modules' => $slot->pack->modules->pluck('slug')->values(),
        ];

        if ($want) {
            $sign = app(\App\Services\OfflineTokenService::class)
                    ->issue(env('OFFLINE_SIGNING_KID','v1'), $request->user(), $slot);
            $payload += $sign;
        }

        return response()->json($payload);
    }
}