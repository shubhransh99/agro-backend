<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureOpenApiDocsAreAccessible
{
    /**
     * Restrict API documentation to explicitly enabled environments and users.
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(config('openapi.enabled'), 404);

        if (app()->environment(['local', 'staging', 'development'])) {
            return $next($request);
        }

        if (app()->environment('production') && Auth::guard('web')->check()) {
            return $next($request);
        }

        abort(404);
    }
}
