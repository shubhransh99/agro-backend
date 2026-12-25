<?php

namespace App\Models;

use App\Models\Concerns\DeletesPublicFiles;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GalleryImage extends Model
{
    use DeletesPublicFiles;

    protected $fillable = [
        'event_id',
        'image',
        'alt_text',
        'caption',
        'is_active',
        'show_in_global_gallery',
        'event_sort_order',
        'global_sort_order',
    ];

    /** @var array<int, string> */
    private array $publicFilesPendingDeletion = [];

    protected static function booted(): void
    {
        static::creating(function (GalleryImage $image): void {
            if ($image->event_id !== null && $image->getAttribute('event_sort_order') === null) {
                $image->event_sort_order = static::nextEventSortOrder($image->event_id);
            } elseif ($image->getAttribute('event_sort_order') === null) {
                $image->event_sort_order = 0;
            }

            if ($image->show_in_global_gallery && $image->getAttribute('global_sort_order') === null) {
                $image->global_sort_order = static::nextGlobalSortOrder();
            } elseif ($image->getAttribute('global_sort_order') === null) {
                $image->global_sort_order = 0;
            }
        });

        static::updating(function (GalleryImage $image): void {
            if ($image->isDirty('event_id')
                && $image->event_id !== null
                && in_array($image->event_sort_order, [null, 0], true)) {
                $image->event_sort_order = static::nextEventSortOrder($image->event_id);
            }

            if ($image->isDirty('show_in_global_gallery')
                && ! (bool) $image->getRawOriginal('show_in_global_gallery')
                && $image->show_in_global_gallery
                && in_array($image->global_sort_order, [null, 0], true)) {
                $image->global_sort_order = static::nextGlobalSortOrder();
            }
        });

        static::updated(function (GalleryImage $image): void {
            if ($image->wasChanged('image')) {
                $image->deletePublicFilesAfterCommit([$image->getRawOriginal('image')]);
            }
        });

        static::deleting(function (GalleryImage $image): void {
            $image->publicFilesPendingDeletion = collect([$image->image])->filter()->all();
        });

        static::deleted(function (GalleryImage $image): void {
            $image->deletePublicFilesAfterCommit($image->publicFilesPendingDeletion);
        });
    }

    private static function nextEventSortOrder(int|string $eventId): int
    {
        return (int) static::query()
            ->where('event_id', $eventId)
            ->max('event_sort_order') + 1;
    }

    private static function nextGlobalSortOrder(): int
    {
        return (int) static::query()
            ->where('show_in_global_gallery', true)
            ->max('global_sort_order') + 1;
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'show_in_global_gallery' => 'boolean',
            'event_sort_order' => 'integer',
            'global_sort_order' => 'integer',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeGlobal(Builder $query): Builder
    {
        return $query->where('show_in_global_gallery', true);
    }
}
