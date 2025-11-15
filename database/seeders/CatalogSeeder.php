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

        $analyzer = Product::firstOrCreate(
            ['slug' => 'analyzer'],
            ['name' => 'Analyzer']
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

        // Integrator packs
        $combPack = Pack::firstOrCreate(
            ['product_id' => $integrator->id, 'slug' => 'combination-pack'],
            ['name' => 'Combination Pack']
        );
        $combPack->modules()->sync([$combination->id]);

        $specPack = Pack::firstOrCreate(
            ['product_id' => $integrator->id, 'slug' => 'spectrum-pack'],
            ['name' => 'Spectrum Pack']
        );
        $specPack->modules()->sync([$spectrum->id]);

        $fullPack = Pack::firstOrCreate(
            ['product_id' => $integrator->id, 'slug' => 'full-pack'],
            ['name' => 'Full Pack']
        );
        $fullPack->modules()->sync([$combination->id, $spectrum->id]);

        // Analyzer left empty for now (we’ll define its packs/modules later as needed)
    }
}