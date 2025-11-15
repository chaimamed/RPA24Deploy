<?php

namespace App\Console\Commands;

use App\Models\Pack;
use App\Models\Product;
use App\Models\User;
use App\Services\LicenseService;
use App\Services\ShareKeyService;
use App\Services\SlotService;
use Carbon\Carbon;
use Illuminate\Console\Command;

class DemoMakeLicense extends Command
{
    protected $signature = 'demo:make-license
        {--email= : Owner user email (required)}
        {--product= : Product slug, e.g., integrator (required)}
        {--comb=0 : Number of Combination Pack slots}
        {--spec=0 : Number of Spectrum Pack slots}
        {--full=0 : Number of Full Pack slots}
        {--days=365 : License duration in days (from today)}';

    protected $description = 'Create or update a license for a user + add slots by pack; prints share keys if newly created';

    public function handle(LicenseService $licenseSvc, SlotService $slotSvc, ShareKeyService $shareKeySvc): int
    {
        if (app()->isProduction() && ! $this->confirm('Run in production?')) return self::FAILURE;
        
        $email   = (string)$this->option('email');
        $product = (string)$this->option('product');

        if (! $email || ! $product) {
            $this->error('--email and --product are required');
            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();
        if (! $user) {
            $this->error("User not found: $email");
            return self::FAILURE;
        }

        $product = Product::where('slug', $product)->first();
        if (! $product) {
            $this->error('Product not found');
            return self::FAILURE;
        }

        $days = (int)$this->option('days');
        $start = Carbon::today();
        $end   = Carbon::today()->addDays(max(1, $days) - 1); // inclusive

        $license = $licenseSvc->createOrUpdateLicense($user, $product, $start, $end);
        $this->info("License #{$license->license_no} for {$user->email} ({$product->slug})");
        $this->line("Start: {$license->start_date}  End: {$license->end_date}  Status: {$license->status->value}");

        // Resolve packs by slug (convention from your seeder)
        $slugMap = [
            'comb' => 'combination-pack',
            'spec' => 'spectrum-pack',
            'full' => 'full-pack',
        ];
        $quantities = [];
        foreach ($slugMap as $opt => $packSlug) {
            $qty = (int)$this->option($opt);
            if ($qty > 0) {
                $pack = Pack::where('product_id', $product->id)->where('slug', $packSlug)->first();
                if (! $pack) {
                    $this->warn("Pack not found: $packSlug (skipping)");
                    continue;
                }
                $quantities[$pack->id] = $qty;
            }
        }

        $added = $slotSvc->addSlots($license, $user, $quantities);
        $this->info("Added $added slot(s).");

        // Ensure share keys exist for packs that got new slots
        if ($added > 0) {
            foreach (array_keys($quantities) as $packId) {
                $pack = Pack::find($packId);
                $token = $shareKeySvc->ensureShareKey($user, $pack);
                if ($token) {
                    $this->warn("ShareKey (save this NOW; shown once) for pack={$pack->slug}:");
                    $this->line($token);
                } else {
                    $this->line("ShareKey already exists for pack={$pack->slug} (not re-shown).");
                }
            }
        }

        $this->info('Done.');
        return self::SUCCESS;
    }
}