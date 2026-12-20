<?php

namespace App\Filament\Resources\TechnicalGradeItems\Pages;

use App\Filament\Resources\TechnicalGradeItems\TechnicalGradeItemResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditTechnicalGradeItem extends EditRecord
{
    protected static string $resource = TechnicalGradeItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
