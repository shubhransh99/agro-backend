<?php

namespace App\Filament\Resources\TechnicalGradeItems\Pages;

use App\Filament\Resources\TechnicalGradeItems\TechnicalGradeItemResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTechnicalGradeItems extends ListRecords
{
    protected static string $resource = TechnicalGradeItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
