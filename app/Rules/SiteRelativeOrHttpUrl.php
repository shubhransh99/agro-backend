<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SiteRelativeOrHttpUrl implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            return;
        }

        $isRelativePath = str_starts_with($value, '/')
            && ! str_starts_with($value, '//')
            && ! str_contains($value, '\\');
        $scheme = parse_url($value, PHP_URL_SCHEME);
        $isHttpUrl = filter_var($value, FILTER_VALIDATE_URL) !== false
            && in_array($scheme, ['http', 'https'], true);

        if (! $isRelativePath && ! $isHttpUrl) {
            $fail("The {$attribute} must be a site-relative path or an HTTP(S) URL.");
        }
    }
}
