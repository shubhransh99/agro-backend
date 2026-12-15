<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiKeyIsValid
{
    /**
     * @param  Closure(Request): Response  $next
     *
     * @throws AuthenticationException
     */
    public function handle(Request $request, Closure $next): Response
    {
        $providedKey = $request->header((string) config('api.key_header', 'X-API-Key'));
        $configuredKeys = config('api.keys', []);

        if (! is_string($providedKey) || ! $this->matchesConfiguredKey($providedKey, $configuredKeys)) {
            throw new AuthenticationException('Invalid API key.');
        }

        return $next($request);
    }

    /**
     * @param  array<int, mixed>  $configuredKeys
     */
    private function matchesConfiguredKey(string $providedKey, array $configuredKeys): bool
    {
        foreach ($configuredKeys as $configuredKey) {
            if (is_string($configuredKey) && hash_equals($configuredKey, $providedKey)) {
                return true;
            }
        }

        return false;
    }
}
