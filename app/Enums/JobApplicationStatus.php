<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum JobApplicationStatus: string implements HasColor, HasLabel
{
    case Applied = 'applied';
    case Shortlisted = 'shortlisted';
    case Interviewed = 'interviewed';
    case Rejected = 'rejected';
    case Hired = 'hired';
    case Spam = 'spam';

    public function getLabel(): string
    {
        return match ($this) {
            self::Applied => 'Applied',
            self::Shortlisted => 'Shortlisted',
            self::Interviewed => 'Interviewed',
            self::Rejected => 'Rejected',
            self::Hired => 'Hired',
            self::Spam => 'Spam',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Applied => 'info',
            self::Shortlisted => 'warning',
            self::Interviewed => 'primary',
            self::Rejected => 'danger',
            self::Hired => 'success',
            self::Spam => 'gray',
        };
    }
}
