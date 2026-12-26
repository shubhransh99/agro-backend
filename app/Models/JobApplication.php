<?php

namespace App\Models;

use App\Enums\JobApplicationStatus;
use App\Models\Concerns\DeletesPrivateCareerResume;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobApplication extends Model
{
    use DeletesPrivateCareerResume;

    protected $fillable = [
        'job_opening_id',
        'reference',
        'job_title_snapshot',
        'department_name_snapshot',
        'full_name',
        'email',
        'phone',
        'resume_path',
        'resume_original_name',
        'resume_mime_type',
        'resume_size',
        'cover_letter',
        'terms_accepted',
        'status',
        'internal_notes',
        'ip_address',
        'user_agent',
    ];

    protected function casts(): array
    {
        return [
            'resume_size' => 'integer',
            'terms_accepted' => 'boolean',
            'status' => JobApplicationStatus::class,
        ];
    }

    public function jobOpening(): BelongsTo
    {
        return $this->belongsTo(JobOpening::class);
    }
}
