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
            'basic-pack' => 0,
            'pro-pack'   => 166.66, //2000 dzd / year
        ];

        foreach ($map as $slug => $price) {
            Pack::where('slug', $slug)->update(['price_monthly_dzd' => $price]);
        }

        // Fallback by name (if slugs missing)
        Pack::where('name', 'Basic')->update(['price_monthly_dzd' => 0]);
        Pack::where('name', 'Pro')->update(['price_monthly_dzd' => 166.66]); //2000 dzd / year
    }
}