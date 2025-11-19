<?php

namespace Database\Seeders;

use App\Models\AppVersion;
use Illuminate\Database\Seeder;

class AppVersionSeeder extends Seeder
{
    public function run(): void
    {
        // RPA24 Integrator versions
        AppVersion::create([
            'version' => '5.0.0.0',
            'app_name' => 'RPA24Integrator',
            'product_display_name' => 'RPA24 Integrator',
            'product_description' => 'Seismic analysis and load combination tool for Robot Structural Analysis',
            'changelog' => [
                'Fixed a bug where exporting combinations to robot appends on prior combinations rather than overriding them',
                'Fixed a bug where the Q/RF factor wasn\'t showing',
                'Added Login functionality',
                'Added Profile information section',
                'Improved Design',
                'Hardened Security',
            ],
            'file_path' => 'downloads/RPA24Integrator-5.0.0.0.exe',
            'file_size' => 45678900,
            'released_at' => now(),
            'is_stable' => true,
        ]);
    }
}