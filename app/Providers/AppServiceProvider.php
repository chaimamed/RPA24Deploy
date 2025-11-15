<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('api-login', function (Request $r) {
            $key = strtolower((string)$r->input('email')).'|'.$r->ip();
            return [ \Illuminate\Cache\RateLimiting\Limit::perMinute(5)->by($key) ];
        });
        
        RateLimiter::for('share-submissions', function (Request $request) {
            return [
                // per-IP guard
                Limit::perMinute(10)->by($request->ip()),
                // optional per-user guard (when authenticated)
                Limit::perMinute(20)->by(optional($request->user())->id ?: 'guest'),
            ];
        });
    }
}
