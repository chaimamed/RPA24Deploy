<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\License;
use App\Models\Slot;
use App\Enums\LicenseStatus;
use App\Enums\SlotStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminUserController extends Controller
{
    public function toggleBlock(Request $request, User $user)
    {
        $me = $request->user();
        $can = ($me->role === 'superadmin') || (bool) data_get($me->rights, 'manage_users', false);
        if (!$can) return back()->with('error','Not allowed.');

        return DB::transaction(function () use ($user) {
            if ($user->status === 'blocked') {
                // UNBLOCK
                $user->status = 'active';
                $user->save();

                // Restore previously blocked licenses/slots for this user.
                // If you have a dedicated service, call it; else do a simple restore:
                $licenses = License::where('user_id', $user->id)->get();
                foreach ($licenses as $lic) {
                    // Only flip those that are blocked
                    if ((string)$lic->status->value === 'blocked' || (string)$lic->status === 'blocked') {
                        $lic->status = LicenseStatus::Active;
                        $lic->save();
                        // Unblock owned slots
                        Slot::where('license_id', $lic->id)
                            ->where('owner_user_id', $user->id)
                            ->where('status', SlotStatus::Blocked)
                            ->update(['status' => SlotStatus::Free]);
                    }
                }

                \log_event('admin.user.unblock', ['admin_id'=>auth()->id(), 'user_id'=>$user->id]);
                return back()->with('success','User unblocked.');
            }

            // BLOCK
            $user->status = 'blocked';
            $user->save();

            // Block all this user's licenses & his OWNED slots
            $licenses = License::where('user_id', $user->id)->get();
            foreach ($licenses as $lic) {
                $lic->status = LicenseStatus::Blocked; // enum or string 'blocked'
                $lic->save();
                Slot::where('license_id', $lic->id)
                    ->where('owner_user_id', $user->id)
                    ->whereIn('status', [SlotStatus::Free, SlotStatus::Assigned, SlotStatus::Active])
                    ->update(['status' => SlotStatus::Blocked]);
            }

            \log_event('admin.user.block', ['admin_id'=>auth()->id(), 'user_id'=>$user->id]);
            return back()->with('success','User blocked.');
        });
    }
}