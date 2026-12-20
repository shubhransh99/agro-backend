<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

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
        RateLimiter::for('api.read', function (Request $request): Limit {
            $header = (string) config('api.key_header', 'X-API-Key');
            $key = (string) $request->header($header, 'missing-api-key');

            return Limit::perMinute((int) config('api.rate_limit_per_minute', 600))
                ->by(hash('sha256', $key));
        });
    }
}
