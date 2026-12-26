<?php

namespace App\Models;

use App\Enums\EmploymentType;
use App\Enums\JobOpeningStatus;
use App\Enums\WorkMode;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class JobOpening extends Model
{
    protected $fillable = [
        'department_id',
        'title',
        'slug',
        'short_description',
        'location',
        'location_city',
        'location_region',
        'location_country',
        'work_mode',
        'employment_type',
        'overview',
        'primary_duties',
        'qualifications',
        'status',
        'sort_order',
        'published_at',
        'application_deadline',
        'meta_title',
        'meta_description',
    ];

    protected static function booted(): void
    {
        static::creating(function (JobOpening $job): void {
            if (! array_key_exists('status', $job->getAttributes()) || $job->getAttribute('status') === null) {
                $job->status = JobOpeningStatus::Draft;
            }

            if (! array_key_exists('sort_order', $job->getAttributes()) || $job->getAttribute('sort_order') === null) {
                $job->sort_order = (int) static::query()->max('sort_order') + 1;
            }
        });

        static::saving(function (JobOpening $job): void {
            $errors = [];

            $departmentQuery = Department::query()->whereKey($job->department_id);

            if (DB::transactionLevel() > 0) {
                $departmentQuery->lockForUpdate();
            }

            $department = $departmentQuery->first();

            if (! $department?->is_active) {
                $errors['department_id'] = 'The selected department must be active.';
            }

            if (filled($job->location_country)) {
                $job->location_country = strtoupper(trim((string) $job->location_country));

                if (! preg_match('/^[A-Z]{2}$/', $job->location_country)) {
                    $errors['location_country'] = 'The location country must be a two-letter country code.';
                }
            }

            if ($job->status !== JobOpeningStatus::Draft) {
                foreach ([
                    'short_description' => 'A short description is required outside draft status.',
                    'location' => 'A location is required outside draft status.',
                    'work_mode' => 'A work mode is required outside draft status.',
                    'employment_type' => 'An employment type is required outside draft status.',
                    'overview' => 'An overview is required outside draft status.',
                    'primary_duties' => 'Primary duties are required outside draft status.',
                    'qualifications' => 'Qualifications are required outside draft status.',
                ] as $attribute => $message) {
                    if (blank($job->getAttribute($attribute))) {
                        $errors[$attribute] = $message;
                    }
                }
            }

            if ($job->status === JobOpeningStatus::Published && $job->published_at === null) {
                $job->published_at = now();
            }

            if ($job->published_at?->isFuture()) {
                $errors['published_at'] = 'The published at date cannot be in the future.';
            }

            if (
                $job->status === JobOpeningStatus::Published
                && $job->application_deadline?->isPast()
            ) {
                $errors['application_deadline'] = 'A published job cannot have a past application deadline.';
            }

            if ($errors !== []) {
                throw ValidationException::withMessages($errors);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'work_mode' => WorkMode::class,
            'employment_type' => EmploymentType::class,
            'status' => JobOpeningStatus::class,
            'sort_order' => 'integer',
            'published_at' => 'datetime',
            'application_deadline' => 'datetime',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function scopePubliclyOpen(Builder $query): Builder
    {
        return $query->where('status', JobOpeningStatus::Published)
            ->where('published_at', '<=', now())
            ->where(function (Builder $query): void {
                $query->whereNull('application_deadline')
                    ->orWhere('application_deadline', '>=', now());
            })
            ->whereHas('department', fn (Builder $query): Builder => $query->active());
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->whereIn('status', [
            JobOpeningStatus::Published->value,
            JobOpeningStatus::Closed->value,
        ])->where('published_at', '<=', now())
            ->whereHas('department', fn (Builder $query): Builder => $query->active());
    }

    public function isAcceptingApplications(): bool
    {
        if (
            $this->status !== JobOpeningStatus::Published
            || $this->published_at === null
            || $this->published_at->isFuture()
            || ($this->application_deadline !== null && $this->application_deadline->isPast())
        ) {
            return false;
        }

        if ($this->relationLoaded('department')) {
            return (bool) $this->department?->is_active;
        }

        return $this->department()->active()->exists();
    }
}
