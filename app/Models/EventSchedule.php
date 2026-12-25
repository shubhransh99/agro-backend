<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Validation\ValidationException;

class EventSchedule extends Model
{
    protected $fillable = [
        'event_id',
        'starts_at',
        'ends_at',
        'sort_order',
    ];

    protected static function booted(): void
    {
        static::creating(function (EventSchedule $schedule): void {
            if (! array_key_exists('sort_order', $schedule->getAttributes()) || $schedule->getAttribute('sort_order') === null) {
                $schedule->sort_order = (int) static::query()
                    ->where('event_id', $schedule->event_id)
                    ->max('sort_order') + 1;
            }
        });

        static::saving(function (EventSchedule $schedule): void {
            if ($schedule->starts_at !== null
                && $schedule->ends_at !== null
                && $schedule->ends_at->lt($schedule->starts_at)) {
                throw ValidationException::withMessages([
                    'ends_at' => 'The end date must be after or equal to the start date.',
                ]);
            }
        });
    }

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }
}
