<?php

namespace App\Filament\Resources\BulkProductItems\Pages;

use App\Filament\Resources\BulkProductItems\BulkProductItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBulkProductItem extends EditRecord
{
    protected static string $resource = BulkProductItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
