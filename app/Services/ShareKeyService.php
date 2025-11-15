<?php

namespace App\Services;

use App\Models\Pack;
use App\Models\ShareKey;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class ShareKeyService
{
    /**
     * Ensure there is exactly one share key per (owner, product, pack).
     * Returns the plaintext token if newly created; otherwise null.
     */
    public function ensureShareKey(User $owner, Pack $pack, ?int $maxUses = null): ?string
    {
        $existing = ShareKey::where([
            'owner_user_id' => $owner->id,
            'product_id'    => $pack->product_id,
            'pack_id'       => $pack->id,
        ])->first();

        if ($existing) {
            return null; // do not re-expose token
        }

        $token = Str::random(40);
        ShareKey::create([
            'owner_user_id' => $owner->id,
            'product_id'    => $pack->product_id,
            'pack_id'       => $pack->id,
            'token_hash'    => hash('sha256', $token),
            'token_plain'   => $token,     // encrypted at rest
            'max_uses'      => $maxUses,
            'uses_count'    => 0,
        ]);

        return $token;
    }

    /**
     * Rotate a new token (invalidate the old one). Returns the new plaintext token.
     *
     * @return string
     */
    public function rotate(int $ownerUserId, int $productId, ?int $packId, ?int $maxUses = null): string
    {
        return DB::transaction(function () use ($ownerUserId, $productId, $packId, $maxUses) {
            $plain = Str::random(48);
            $hash  = hash('sha256', $plain);

            $attrs  = [
                'owner_user_id' => $ownerUserId,
                'product_id'    => $productId,
                'pack_id'       => $packId,
            ];

            // only update token + un-revoke; keep uses_count
            $key = ShareKey::updateOrCreate($attrs, [
                'token_hash'  => $hash,
                'token_plain' => $plain, // encrypted at rest
                'revoked_at'  => null,
                'updated_at'  => now(),
            ]);

            // if caller provided a new cap, set it; otherwise keep existing
            if (!is_null($maxUses)) {
                $key->max_uses = $maxUses;
                $key->save();
            }

            return $plain;
        });
    }
}