<?php

namespace App\Filament\Resources\ExportProductItems\Pages;

use App\Filament\Resources\ExportProductItems\ExportProductItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditExportProductItem extends EditRecord
{
    protected static string $resource = ExportProductItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
