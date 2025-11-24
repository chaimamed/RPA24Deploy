<?php

namespace Database\Seeders;

use App\Models\Module;
use App\Models\Pack;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        // Helper
        $slug = fn(string $s) => Str::of($s)->slug()->toString();

        // Products
        $integrator = Product::firstOrCreate(
            ['slug' => 'integrator'],
            ['name' => 'Integrator']
        );

        // Integrator modules
        $combination = Module::firstOrCreate(
            ['product_id' => $integrator->id, 'slug' => 'combination'],
            ['name' => 'Combination']
        );

        $spectrum = Module::firstOrCreate(
            ['product_id' => $integrator->id, 'slug' => 'spectrum'],
            ['name' => 'Spectrum']
        );
        
        $spectrumZ = Module::firstOrCreate(
            ['product_id' => $integrator->id, 'slug' => 'spectrum-z'],
            ['name' => 'Spectrum Z']
        );

        $rigidLink = Module::firstOrCreate(
            ['product_id' => $integrator->id, 'slug' => 'rigid-link'],
            ['name' => 'Rigid Link']
        );

        // Integrator packs
        // New packs:
        // - basic-pack (combination + spectrum) — free (0 DZD)
        // - pro-pack   (combination + spectrum + spectrum-z + rigidLink) — paid
        $basicPack = Pack::firstOrCreate(
            ['product_id' => $integrator->id, 'slug' => 'basic-pack'],
            ['name' => 'Basic Pack']
        );
        $basicPack->modules()->sync([$combination->id, $spectrum->id]);

        $proPack = Pack::firstOrCreate(
            ['product_id' => $integrator->id, 'slug' => 'pro-pack'],
            ['name' => 'Pro Pack']
        );
        $proPack->modules()->sync([$combination->id, $spectrum->id, $spectrumZ->id, $rigidLink]);
    }
}