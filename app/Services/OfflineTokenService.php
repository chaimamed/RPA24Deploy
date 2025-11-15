<?php

namespace App\Services;

use App\Models\Slot;
use Illuminate\Support\Str;

class OfflineTokenService
{
    // Put your RSA private key (PEM) in ENV: OFFLINE_SIGNING_KEY
    // And a key id in OFFLINE_SIGNING_KID to allow rotation.
    public function issue(string $kid, \App\Models\User $user, Slot $slot): array
    {
        $now = now()->utc();
        $licEnd = $slot->license->end_date->endOfDay()->utc();
        $exp = min($licEnd->getTimestamp(), $now->copy()->addDays(30)->getTimestamp()); // 30-day offline cap

        $payload = [
            'iss' => config('app.url'),
            'kid' => $kid,
            'alg' => 'RS256',
            'uid' => $user->id,
            'sid' => $slot->id,
            'pid' => $slot->pack->product_id,
            'modules' => $slot->pack->modules()->pluck('slug')->values(),
            'iat' => $now->getTimestamp(),
            'nbf' => $now->getTimestamp(),
            'exp' => $exp,
            'lic_end' => $licEnd->getTimestamp(),
            'fp'  => optional($slot->device)->fingerprint, // may be null when not provided
            'cpu' => optional($slot->device)->cpu_hash,
            'macs'=> optional($slot->device)->macs_hash,
            'ver' => 1,
        ];

        $header = ['typ'=>'EAT','alg'=>'RS256','kid'=>$kid];
        $b64 = fn($a)=>rtrim(strtr(base64_encode(json_encode($a, JSON_UNESCAPED_SLASHES)), '+/','-_'),'=');
        $toSign = $b64($header).'.'.$b64($payload);

        $raw = env('OFFLINE_SIGNING_KEY_B64')
            ? base64_decode(env('OFFLINE_SIGNING_KEY_B64'))
            : env('OFFLINE_SIGNING_KEY');

        if ($raw && str_contains($raw, '\n')) {
            $raw = str_replace('\n', PHP_EOL, $raw);
        }

        $priv = openssl_pkey_get_private($raw);
        if (!$priv) {
            throw new \RuntimeException('OFFLINE_SIGNING_KEY invalid or missing.');
        }
        openssl_sign($toSign, $sig, $priv, OPENSSL_ALGO_SHA256);
        $token = $toSign.'.'.rtrim(strtr(base64_encode($sig), '+/','-_'),'=');

        return ['offline_token' => $token, 'server_time' => $now->toIso8601String()];
    }
}
