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

        AppVersion::create([
            'version' => '4.9.0.0',
            'app_name' => 'RPA24Integrator',
            'product_display_name' => 'RPA24 Integrator',
            'product_description' => 'Seismic analysis and load combination tool for Robot Structural Analysis',
            'changelog' => [
                'Added spectrum generation feature',
                'Improved load combination algorithms',
                'Fixed minor UI bugs',
            ],
            'file_path' => 'downloads/RPA24Integrator-4.9.0.0.exe',
            'file_size' => 42345600,
            'released_at' => now()->subDays(30),
            'is_stable' => true,
        ]);

        // Analyzer versions
        AppVersion::create([
            'version' => '1.2.0.0',
            'app_name' => 'RPA24Analyzer',
            'product_display_name' => 'RPA24 Analyzer',
            'product_description' => 'Rapid model checks and result exploration tool',
            'changelog' => [
                'Added visual diagnostics dashboard',
                'Improved data import performance',
                'Added scenario comparison feature',
                'Fixed charting bugs',
            ],
            'file_path' => 'downloads/RPA24Analyzer-1.2.0.0.exe',
            'file_size' => 38456700,
            'released_at' => now()->subDays(15),
            'is_stable' => true,
        ]);

        AppVersion::create([
            'version' => '1.1.0.0',
            'app_name' => 'RPA24Analyzer',
            'product_display_name' => 'RPA24 Analyzer',
            'product_description' => 'Rapid model checks and result exploration tool',
            'changelog' => [
                'Initial public release',
                'Fast import & smart preprocessing',
                'Export to reports & drawings',
            ],
            'file_path' => 'downloads/RPA24Analyzer-1.1.0.0.exe',
            'file_size' => 35234500,
            'released_at' => now()->subDays(60),
            'is_stable' => true,
        ]);
    }
}