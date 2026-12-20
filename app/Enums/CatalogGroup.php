<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum CatalogGroup: string implements HasLabel
{
    case BrandProducts = 'brand_products';
    case TechnicalGrade = 'technical_grade';
    case BulkProducts = 'bulk_products';
    case Exports = 'exports';

    public function getLabel(): string
    {
        return match ($this) {
            self::BrandProducts => 'Brand Products',
            self::TechnicalGrade => 'Technical Grade',
            self::BulkProducts => 'Bulk Products',
            self::Exports => 'Exports',
        };
    }
}
