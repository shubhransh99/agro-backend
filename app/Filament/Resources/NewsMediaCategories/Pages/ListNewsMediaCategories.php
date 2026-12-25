<?php

namespace App\Filament\Resources\NewsMediaCategories\Pages;

use App\Filament\Resources\NewsMediaCategories\NewsMediaCategoryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListNewsMediaCategories extends ListRecords
{
    protected static string $resource = NewsMediaCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
