<?php

namespace App\Services\Careers;

use App\Models\JobApplication;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class JobApplicationResumeService
{
    public function isDownloadable(JobApplication $application): bool
    {
        $path = $application->resume_path;

        if (! $this->isSafePath($path)) {
            return false;
        }

        try {
            return Storage::disk('local')->exists($path);
        } catch (Throwable) {
            return false;
        }
    }

    public function download(JobApplication $application): StreamedResponse
    {
        $path = $application->resume_path;

        abort_unless($this->isSafePath($path), 404);

        $disk = Storage::disk('local');

        abort_unless($disk->exists($path), 404);

        return $disk->download(
            $path,
            $application->resume_original_name,
            [
                'Cache-Control' => 'no-store, private',
                'X-Content-Type-Options' => 'nosniff',
            ],
        );
    }

    private function isSafePath(mixed $path): bool
    {
        if (
            ! is_string($path)
            || ! str_starts_with($path, 'careers/resumes/')
            || $path === 'careers/resumes/'
            || str_contains($path, '\\')
            || str_contains($path, "\0")
        ) {
            return false;
        }

        $segments = explode('/', $path);

        return ! in_array('..', $segments, true)
            && ! in_array('.', $segments, true);
    }
}
