<?php

namespace App\Http\Middleware;

use App\Models\License;
use App\Models\LicenseScheduledChange;
use App\Services\LicenseLifecycleService;
use Closure;

class AutoApplyLicenseExtensions
{
    public function __construct(private LicenseLifecycleService $lifecycle) {}

    public function handle($request, Closure $next)
    {
        $user = $request->user();
        if ($user) {
            // Find licenses for this user that actually have a pending change
            $licenseIds = LicenseScheduledChange::whereNull('applied_at')
                ->whereIn('license_id', function ($q) use ($user) {
                    $q->select('id')->from('licenses')->where('user_id', $user->id);
                })->pluck('license_id')->unique();

            if ($licenseIds->isNotEmpty()) {
                $licenses = License::whereIn('id', $licenseIds)->get();
                foreach ($licenses as $lic) {
                    // Will only apply if lic is past end_date
                    $this->lifecycle->maybeApplyOnExpiry($lic);
                }
            }
        }

        return $next($request);
    }
}
