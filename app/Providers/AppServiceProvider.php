<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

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

        RateLimiter::for('api.submissions', function (Request $request): array {
            $emailInput = $request->input('email');
            $email = is_string($emailInput) ? Str::lower(trim($emailInput)) : '';
            $route = (string) ($request->route()?->getName() ?? $request->path());
            $header = (string) config('api.key_header', 'X-API-Key');
            $key = (string) $request->header($header, 'missing-api-key');
            $identity = $email !== '' ? "email|{$email}" : 'ip|'.($request->ip() ?? 'unknown');

            return [
                Limit::perMinute((int) config('api.submission_per_minute', 5))
                    ->by(hash('sha256', "submission-minute|{$key}|{$identity}|{$route}")),
                Limit::perHour((int) config('api.submission_per_hour', 20))
                    ->by(hash('sha256', "submission-hour|{$key}|{$identity}|{$route}")),
                Limit::perMinute((int) config('api.submission_global_per_minute', 120))
                    ->by(hash('sha256', "submission-global|{$key}|{$route}")),
            ];
        });
    }
}
