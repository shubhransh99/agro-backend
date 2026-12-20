<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ProductHighlightType: string implements HasColor, HasLabel
{
    case Feature = 'feature';
    case Advantage = 'advantage';

    public function getLabel(): string
    {
        return match ($this) {
            self::Feature => 'Feature',
            self::Advantage => 'Advantage',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Feature => 'info',
            self::Advantage => 'success',
        };
    }
}
