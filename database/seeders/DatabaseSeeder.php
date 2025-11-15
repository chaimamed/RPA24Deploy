<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Core catalog
        $this->call(CatalogSeeder::class);

        // Packs prices
        $this->call(\Database\Seeders\PackPriceSeeder::class);

        // App versions
        $this->call(AppVersionSeeder::class);

        // Dev bootstrap (only in local)
        if (app()->environment('local')) {
            $this->call(DevBootstrapSeeder::class);
        }

        
    }
}