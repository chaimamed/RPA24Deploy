<?php

namespace App\Console\Commands;

use App\Enums\LicenseStatus;
use App\Models\License;
use App\Models\LicenseScheduledChange;
use App\Services\LicenseLifecycleService;
use Illuminate\Console\Command;

class ExpireLicenses extends Command
{
    protected $signature = 'licenses:expire';
    protected $description = 'Mark past-due licenses as expired & blocked, then apply on-expiry changes';

    public function handle(LicenseLifecycleService $lifecycle): int
    {
        $now    = now();
        $today  = $now->toDateString();
        $newlyExpired = 0;

        // 1) Ensure every past-due license is in a consistent state
        //    (flip to expired if needed + block its slots). Idempotent.
        License::whereDate('end_date', '<', $today)
            ->chunkById(200, function ($chunk) use ($lifecycle, &$newlyExpired) {
                foreach ($chunk as $license) {
                    $before = $license->status;
                    // Will flip to expired + block slots if end_date < today.
                    $lifecycle->ensureFreshStatus($license);

                    // Reload to see the final status after ensureFreshStatus()
                    $license->refresh();

                    if ($before !== LicenseStatus::Expired && $license->status === LicenseStatus::Expired) {
                        \log_event('license.expired', [
                            'license_id' => $license->id,
                            'user_id'    => $license->user_id,
                            'product_id' => $license->product_id,
                            'ended_at'   => optional($license->end_date)->toDateString(),
                        ]);
                        $newlyExpired++;
                    }
                }
            });

        $this->info("Checked licenses; newly expired today: {$newlyExpired}.");

        // 2) Apply scheduled changes that are due (apply_at <= now), using the
        //    same atomic logic as the web path (maybeApplyOnExpiry).
        $dueLicenseIds = LicenseScheduledChange::whereNull('applied_at')
            ->where('apply_at', '<=', $now)
            ->pluck('license_id')
            ->unique()
            ->values();

        $applied = 0;
        if ($dueLicenseIds->isNotEmpty()) {
            License::whereIn('id', $dueLicenseIds)
                ->chunkById(200, function ($chunk) use ($lifecycle, &$applied) {
                    foreach ($chunk as $license) {
                        // Only applies if license is actually past end_date.
                        if ($lifecycle->maybeApplyOnExpiry($license)) {
                            $applied++;
                            \log_event('license.scheduled_change.auto_applied', [
                                'license_id' => $license->id,
                            ]);
                        }
                    }
                });
        }

        $this->info("On-expiry scheduled changes applied: {$applied}.");

        return self::SUCCESS;
    }
}
