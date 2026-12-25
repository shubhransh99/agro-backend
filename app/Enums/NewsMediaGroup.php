<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum NewsMediaGroup: string implements HasLabel
{
    case News = 'news';
    case Event = 'event';

    public function getLabel(): string
    {
        return match ($this) {
            self::News => 'News',
            self::Event => 'Event',
        };
    }
}
