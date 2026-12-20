<?php

namespace App\Filament\Resources\BulkProductItems\Pages;

use App\Filament\Resources\BulkProductItems\BulkProductItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBulkProductItems extends ListRecords
{
    protected static string $resource = BulkProductItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
