<?php

namespace App\Filament\Resources\BrandProducts\Pages;

use App\Filament\Resources\BrandProducts\BrandProductResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBrandProducts extends ListRecords
{
    protected static string $resource = BrandProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
