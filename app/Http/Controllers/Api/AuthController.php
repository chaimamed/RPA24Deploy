<?php

namespace App\Http\Controllers\Api;

use App\Enums\LicenseStatus;
use App\Enums\SlotStatus;
use App\Http\Controllers\Controller;
use App\Models\License;
use App\Models\Product;
use App\Models\Slot;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Request: { email, password, product_slug }
     * Success: 201 -> { token, user: {id,email,username}, entitlement: {slot_id, pack:{id,name,slug}, modules:[...]} }
     * Fail (auth): 401
     * Fail (no assigned slot for product): 403 { code:"NO_ASSIGNED_SLOT" }
     */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'        => ['required','email'],
            'password'     => ['required','string'],
            'product_slug' => ['required','string'],
            'cpu_hash'     => ['nullable','string','max:190'],
            'macs_hash'    => ['nullable','string','max:190'],
        ]);

        $user = User::where('email', $data['email'])->first();
        if (!$user || !Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages(['email' => ['Invalid credentials.']]);
        }
        if ($user && ($user->status ?? 'active') === 'blocked') {
            return response()->json(['code'=>'ACCOUNT_BLOCKED','message'=>'Your account is blocked.'], 403);
        }

        $product = Product::where('slug', $data['product_slug'])->first();
        if (!$product) {
            return response()->json(['message'=>'Unknown product.'], 422);
        }

        // Try an ACTIVE slot on THIS device first (same product, license ACTIVE)
        $activeSlot = \App\Models\Slot::with(['pack.modules','license','device'])
            ->where('assignee_user_id', $user->id)
            ->whereHas('pack', fn($q) => $q->where('product_id', function($qq) use ($data) {
                $qq->select('id')->from('products')->where('slug', $data['product_slug'])->limit(1);
            }))
            ->whereHas('license', fn($q) => $q->where('status', \App\Enums\LicenseStatus::Active))
            ->where('status', \App\Enums\SlotStatus::Active)
            // if hashes provided, enforce device match
            ->when($data['cpu_hash'] ?? null, fn($q, $cpu) =>
                $q->whereHas('device', fn($d) => $d->where('cpu_hash', $cpu)))
            ->when($data['macs_hash'] ?? null, fn($q, $macs) =>
                $q->whereHas('device', fn($d) => $d->where('macs_hash', $macs)))
            ->first();

        // If found, return token + entitlement right away (slot_status=active)
        if ($activeSlot) {
            $token = $user->createToken('wpf-desktop', ['desktop'])->plainTextToken;

            \log_event('api.login', [
                'user_id'   => $user->id,
                'product'   => $product->slug,
                'from'      => 'wpf',
                'slot_id'   => $activeSlot->id,
                'slot_state'=> 'active',
                'cpu_hash'  => $data['cpu_hash'] ?? null,
                'macs_hash' => $data['macs_hash'] ?? null,
            ]);

            $sign = app(\App\Services\OfflineTokenService::class)
           ->issue(env('OFFLINE_SIGNING_KID','v1'), $user, $activeSlot);
           
            return response()->json([
                'token'       => $token,
                'user'        => [
                    'id' => $user->id,
                    'email' => $user->email,
                    'username' => $user->username ?? $user->email,
                ],
                'slot_status' => 'active',
                'entitlement' => [
                    'slot_id' => $activeSlot->id,
                    'pack'    => [
                        'id'   => $activeSlot->pack->id,
                        'name' => $activeSlot->pack->name,
                        'slug' => $activeSlot->pack->slug ?? null,
                    ],
                    'modules' => $activeSlot->pack->modules->pluck('slug')->values(),
                ],
            ] + $sign, 201);
        }

        // Otherwise, look for an ASSIGNED slot for this product with ACTIVE license (any owner)
        $assignedSlot = \App\Models\Slot::with(['pack.modules','license'])
            ->where('assignee_user_id', $user->id)
            ->whereHas('pack', fn($q) => $q->where('product_id', function($qq) use ($data) {
                $qq->select('id')->from('products')->where('slug', $data['product_slug'])->limit(1);
            }))
            ->whereHas('license', fn($q) => $q->where('status', \App\Enums\LicenseStatus::Active))
            ->where('status', \App\Enums\SlotStatus::Assigned)
            ->first();

        if (!$assignedSlot) {
            return response()->json(['code'=>'NO_ASSIGNED_SLOT','message'=>'No assigned slot ready to activate.'], 403);
        }

        // Return token + entitlement for an assigned slot (client will call /activate next)
        $token = $user->createToken('wpf-desktop', ['desktop'])->plainTextToken;
        \log_event('api.login', [
            'user_id'   => $user->id,
            'product'   => $product->slug,
            'from'      => 'wpf',
            'slot_id'   => $assignedSlot->id,
            'slot_state'=> 'assigned',
            'cpu_hash'  => $data['cpu_hash'] ?? null,
            'macs_hash' => $data['macs_hash'] ?? null,
        ]);

        return response()->json([
            'token'       => $token,
            'user'        => [
                'id' => $user->id,
                'email' => $user->email,
                'username' => $user->username ?? $user->email,
            ],
            'slot_status' => 'assigned',
            'entitlement' => [
                'slot_id' => $assignedSlot->id,
                'pack'    => [
                    'id'   => $assignedSlot->pack->id,
                    'name' => $assignedSlot->pack->name,
                    'slug' => $assignedSlot->pack->slug ?? null,
                ],
                'modules' => $assignedSlot->pack->modules->pluck('slug')->values(),
            ],
        ], 201);
        
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();
        \log_event('api.logout', ['user_id' => $request->user()->id]);
        return response()->json(['ok'=>true]);
    }

    public function me(Request $request)
{
    $u = $request->user();
    return response()->json([
        'id'          => $u->id,
        'email'       => $u->email,
        'username'    => $u->username,
        'first_name'  => $u->first_name,
        'last_name'   => $u->last_name,
        'phone'       => $u->phone,
        'date_of_birth'=> $u->date_of_birth,
        'occupation'  => $u->occupation,
        'society'     => $u->society,
        'status'      => $u->status,
        'role'        => $u->role,
    ]);
}
}