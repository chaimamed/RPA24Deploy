<?php

namespace App\Services;

use App\Enums\LicenseStatus;
use App\Models\License;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\CarbonInterface; 

class LicenseService
{
    public function createOrUpdateLicense(User $user, Product $product, CarbonInterface $start, CarbonInterface $end): License
    {
        // One license per (user, product). Update if exists.
        $license = License::firstOrNew([
            'user_id'    => $user->id,
            'product_id' => $product->id,
        ]);

        if (! $license->exists) {
            $license->license_no = 'LIC-'.Str::upper(Str::ulid());
        }

        $license->start_date = $start->toDateString();
        $license->end_date   = $end->toDateString();
        $license->status     = $end->isPast() ? LicenseStatus::Expired : LicenseStatus::Active;
        $license->save();

        return $license;
    }
}