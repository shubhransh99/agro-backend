<?php

namespace App\Services\Careers;

use App\Enums\JobApplicationStatus;
use App\Models\Department;
use App\Models\JobApplication;
use App\Models\JobOpening;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class CreateJobApplicationService
{
    private const REFERENCE_ALPHABET = '23456789ABCDEFGHJKMNPQRSTVWXYZ';

    /** @param array<string, mixed> $data */
    public function create(array $data, Request $request): JobApplication
    {
        $resume = $data['resume'] ?? null;

        if (! $resume instanceof UploadedFile) {
            throw ValidationException::withMessages([
                'resume' => 'A valid resume file is required.',
            ]);
        }

        $directory = 'careers/resumes/'.now()->format('Y/m');
        $resumePath = $resume->store($directory, 'local');

        if (! is_string($resumePath) || ! str_starts_with($resumePath, 'careers/resumes/')) {
            throw new RuntimeException('The resume could not be stored.');
        }

        try {
            return DB::transaction(function () use ($data, $request, $resume, $resumePath): JobApplication {
                $candidate = JobOpening::query()
                    ->publiclyOpen()
                    ->where('slug', $data['slug'])
                    ->first(['id', 'department_id']);

                if ($candidate === null) {
                    throw ValidationException::withMessages([
                        'slug' => 'This job is no longer accepting applications.',
                    ]);
                }

                Department::query()
                    ->whereKey($candidate->department_id)
                    ->lockForUpdate()
                    ->first();

                $job = JobOpening::query()
                    ->publiclyOpen()
                    ->with('department')
                    ->whereKey($candidate->getKey())
                    ->sharedLock()
                    ->first();

                if ($job === null) {
                    throw ValidationException::withMessages([
                        'slug' => 'This job is no longer accepting applications.',
                    ]);
                }

                $attributes = [
                    'job_opening_id' => $job->getKey(),
                    'job_title_snapshot' => $job->title,
                    'department_name_snapshot' => $job->department->name,
                    'full_name' => $data['full_name'],
                    'email' => $data['email'],
                    'phone' => $data['phone'],
                    'resume_path' => $resumePath,
                    'resume_original_name' => $this->originalFilename($resume),
                    'resume_mime_type' => $resume->getMimeType() ?? $resume->getClientMimeType(),
                    'resume_size' => (int) $resume->getSize(),
                    'cover_letter' => $data['cover_letter'] ?? null,
                    'terms_accepted' => $data['terms_accepted'],
                    'status' => JobApplicationStatus::Applied,
                    'internal_notes' => null,
                    'ip_address' => $request->ip(),
                    'user_agent' => $this->userAgent($request),
                ];

                return $this->createWithUniqueReference($attributes);
            });
        } catch (Throwable $exception) {
            $this->deleteStoredResume($resumePath);

            throw $exception;
        }
    }

    /** @param array<string, mixed> $attributes */
    private function createWithUniqueReference(array $attributes): JobApplication
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            try {
                return JobApplication::query()->create([
                    ...$attributes,
                    'reference' => $this->generateReference(),
                ]);
            } catch (UniqueConstraintViolationException $exception) {
                if ($attempt === 4) {
                    throw $exception;
                }
            }
        }

        throw new RuntimeException('A unique application reference could not be generated.');
    }

    private function generateReference(): string
    {
        return 'APP-'.now()->format('Ymd').'-'.$this->randomReferenceSuffix();
    }

    private function randomReferenceSuffix(): string
    {
        $suffix = '';
        $lastIndex = strlen(self::REFERENCE_ALPHABET) - 1;

        for ($index = 0; $index < 8; $index++) {
            $suffix .= self::REFERENCE_ALPHABET[random_int(0, $lastIndex)];
        }

        return $suffix;
    }

    private function originalFilename(UploadedFile $resume): string
    {
        $filename = preg_replace('/[\x00-\x1F\x7F]/u', '', $resume->getClientOriginalName()) ?? '';
        $filename = trim($filename);

        if ($filename === '') {
            $filename = 'resume';
        }

        return mb_strcut($filename, 0, 255, 'UTF-8');
    }

    private function userAgent(Request $request): ?string
    {
        $userAgent = $request->userAgent();

        return $userAgent === null ? null : Str::substr($userAgent, 0, 1000);
    }

    private function deleteStoredResume(string $path): void
    {
        if (
            str_starts_with($path, 'careers/resumes/')
            && ! str_contains($path, '\\')
            && ! preg_match('#(^|/)\.\.(/|$)#', $path)
        ) {
            Storage::disk('local')->delete($path);
        }
    }
}
