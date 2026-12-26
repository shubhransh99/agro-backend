<?php

namespace App\Services\Careers;

use App\Models\JobOpening;

class JobShowService
{
    public function __construct(private readonly CareersRichContentSanitizer $sanitizer) {}

    public function findBySlug(string $slug): JobOpening
    {
        $job = JobOpening::query()
            ->publiclyVisible()
            ->with('department')
            ->where('slug', $slug)
            ->firstOrFail();

        $job->setAttribute('sanitized_overview', $this->sanitizer->sanitize((string) $job->overview));
        $job->setAttribute('sanitized_primary_duties', $this->sanitizer->sanitize((string) $job->primary_duties));
        $job->setAttribute('sanitized_qualifications', $this->sanitizer->sanitize((string) $job->qualifications));

        $related = JobOpening::query()
            ->publiclyOpen()
            ->with('department')
            ->whereKeyNot($job->getKey())
            ->orderByRaw('department_id = ? desc', [$job->department_id])
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $job->setRelation('relatedJobs', $related);

        return $job;
    }
}
