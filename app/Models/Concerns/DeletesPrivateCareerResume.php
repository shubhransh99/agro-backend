<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

trait DeletesPrivateCareerResume
{
    private ?string $careerResumePendingDeletion = null;

    protected static function bootDeletesPrivateCareerResume(): void
    {
        static::deleting(function (self $application): void {
            $application->careerResumePendingDeletion = $application->safeCareerResumePath(
                $application->getAttribute('resume_path'),
            );
        });

        static::deleted(function (self $application): void {
            $path = $application->careerResumePendingDeletion;

            if ($path === null) {
                return;
            }

            DB::afterCommit(static function () use ($path): void {
                Storage::disk('local')->delete($path);
            });
        });
    }

    private function safeCareerResumePath(mixed $path): ?string
    {
        if (! is_string($path) || ! str_starts_with($path, 'careers/resumes/')) {
            return null;
        }

        if (str_contains($path, '\\') || preg_match('#(^|/)\.\.(/|$)#', $path)) {
            return null;
        }

        return $path;
    }
}
