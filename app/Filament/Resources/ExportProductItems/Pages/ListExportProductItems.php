<?php

namespace App\Filament\Resources\ExportProductItems\Pages;

use App\Filament\Resources\ExportProductItems\ExportProductItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListExportProductItems extends ListRecords
{
    protected static string $resource = ExportProductItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
