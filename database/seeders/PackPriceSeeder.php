<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pack;

class PackPriceSeeder extends Seeder
{
    public function run(): void
    {
        // Adjust slugs/names as per your DB
        $map = [
            'combination-pack' => 10000,
            'spectrum-pack'    => 15000,
            'full-pack'        => 22000,
        ];

        foreach ($map as $slug => $price) {
            Pack::where('slug', $slug)->update(['price_monthly_dzd' => $price]);
        }

        // Fallback by name (if slugs missing)
        Pack::where('name', 'Combination')->update(['price_monthly_dzd' => 10000]);
        Pack::where('name', 'Spectrum')->update(['price_monthly_dzd' => 15000]);
        Pack::where('name', 'Full')->update(['price_monthly_dzd' => 22000]);
    }
}