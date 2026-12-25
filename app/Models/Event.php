<?php

namespace App\Models;

use App\Enums\EventStatus;
use App\Enums\NewsMediaGroup;
use App\Models\Concerns\DeletesPublicFiles;
use App\Services\NewsMedia\RichContentAttachmentManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Validation\ValidationException;

class Event extends Model
{
    use DeletesPublicFiles;

    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'excerpt',
        'featured_image',
        'content',
        'location',
        'status',
        'sort_order',
    ];

    /** @var array<int, string> */
    private array $publicFilesPendingDeletion = [];

    /** @var array<int, string> */
    private array $richContentAttachmentsPendingDeletion = [];

    protected static function booted(): void
    {
        static::creating(function (Event $event): void {
            if (! array_key_exists('sort_order', $event->getAttributes()) || $event->getAttribute('sort_order') === null) {
                $event->sort_order = (int) static::query()->max('sort_order') + 1;
            }
        });

        static::saving(function (Event $event): void {
            $errors = [];
            $category = $event->category()->first();

            if ($category?->group !== NewsMediaGroup::Event) {
                $errors['category_id'] = 'The selected category must belong to the event group.';
            }

            if ($event->status !== EventStatus::Draft) {
                foreach ([
                    'excerpt' => 'An excerpt is required outside draft status.',
                    'featured_image' => 'A featured image is required outside draft status.',
                    'content' => 'Content is required outside draft status.',
                    'location' => 'A location is required outside draft status.',
                ] as $attribute => $message) {
                    if (blank($event->getAttribute($attribute))) {
                        $errors[$attribute] = $message;
                    }
                }
            }

            if ($errors !== []) {
                throw ValidationException::withMessages($errors);
            }
        });

        static::updated(function (Event $event): void {
            if ($event->wasChanged('featured_image')) {
                $event->deletePublicFilesAfterCommit([$event->getRawOriginal('featured_image')]);
            }

            if ($event->wasChanged('content')) {
                $attachments = app(RichContentAttachmentManager::class);
                $oldPaths = $attachments->extractAttachmentPaths(
                    $event->getRawOriginal('content'),
                    RichContentAttachmentManager::EVENT_CONTENT_PREFIX,
                );
                $newPaths = $attachments->extractAttachmentPaths(
                    $event->content,
                    RichContentAttachmentManager::EVENT_CONTENT_PREFIX,
                );

                $attachments->deletePublicFilesAfterCommit(
                    array_diff($oldPaths, $newPaths),
                    RichContentAttachmentManager::EVENT_CONTENT_PREFIX,
                );
            }
        });

        static::deleting(function (Event $event): void {
            $event->publicFilesPendingDeletion = collect([$event->featured_image])->filter()->all();
            $event->richContentAttachmentsPendingDeletion = app(RichContentAttachmentManager::class)
                ->extractAttachmentPaths(
                    $event->content,
                    RichContentAttachmentManager::EVENT_CONTENT_PREFIX,
                );
        });

        static::deleted(function (Event $event): void {
            $event->deletePublicFilesAfterCommit($event->publicFilesPendingDeletion);
            app(RichContentAttachmentManager::class)->deletePublicFilesAfterCommit(
                $event->richContentAttachmentsPendingDeletion,
                RichContentAttachmentManager::EVENT_CONTENT_PREFIX,
            );
        });
    }

    protected function casts(): array
    {
        return [
            'status' => EventStatus::class,
            'sort_order' => 'integer',
            'first_starts_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(NewsMediaCategory::class, 'category_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(EventSchedule::class)
            ->orderBy('sort_order')
            ->orderBy('starts_at')
            ->orderBy('id');
    }

    public function galleryImages(): HasMany
    {
        return $this->hasMany(GalleryImage::class)
            ->orderBy('event_sort_order')
            ->orderBy('id');
    }

    public function scopePublishedList(Builder $query): Builder
    {
        return $query->where('status', EventStatus::Published)
            ->whereHas('schedules');
    }

    public function scopePubliclyVisible(Builder $query): Builder
    {
        return $query->whereIn('status', [
            EventStatus::Published,
            EventStatus::Cancelled,
            EventStatus::Completed,
        ])->whereHas('schedules');
    }
}
