<?php

namespace App\Filament\Resources\Events\Concerns;

use App\Enums\EventStatus;
use Carbon\CarbonImmutable;
use Illuminate\Validation\ValidationException;
use Throwable;

trait ValidatesEventFormState
{
    protected function validateEventFormState(): void
    {
        $state = $this->data;
        $schedules = $state['schedules'] ?? [];
        $errors = [];

        foreach ($schedules as $key => $schedule) {
            $startsAt = $schedule['starts_at'] ?? null;
            $endsAt = $schedule['ends_at'] ?? null;

            if (blank($startsAt) || blank($endsAt)) {
                continue;
            }

            try {
                if (CarbonImmutable::parse($endsAt)->lt(CarbonImmutable::parse($startsAt))) {
                    $errors["data.schedules.{$key}.ends_at"] = 'The end date must be after or equal to the start date.';
                }
            } catch (Throwable) {
                // The date fields report malformed values through their own validation rules.
            }
        }

        if (! in_array($state['status'] ?? null, [EventStatus::Draft, EventStatus::Draft->value], true)) {
            foreach ([
                'excerpt' => 'An excerpt is required outside draft status.',
                'featured_image' => 'A featured image is required outside draft status.',
                'content' => 'Content is required outside draft status.',
                'location' => 'A location is required outside draft status.',
            ] as $attribute => $message) {
                if (blank($state[$attribute] ?? null)) {
                    $errors["data.{$attribute}"] = $message;
                }
            }

            if ($schedules === []) {
                $errors['data.schedules'] = 'Add at least one schedule outside draft status.';
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }
    }
}
