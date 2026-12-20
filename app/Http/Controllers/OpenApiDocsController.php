<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class OpenApiDocsController extends Controller
{
    public function index(): View
    {
        return view('docs.api', [
            'title' => config('openapi.title'),
        ]);
    }

    public function specification(): BinaryFileResponse
    {
        return response()->file(resource_path('openapi/openapi.yaml'), [
            'Content-Type' => 'application/yaml; charset=UTF-8',
            'Cache-Control' => 'no-store, private',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
