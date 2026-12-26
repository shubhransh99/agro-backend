<?php

namespace App\Filament\Resources\JobOpenings\Pages;

use App\Filament\Resources\JobOpenings\JobOpeningResource;
use App\Filament\Resources\JobOpenings\Tables\JobOpeningsTable;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditJobOpening extends EditRecord
{
    protected ?bool $hasDatabaseTransactions = true;

    protected static string $resource = JobOpeningResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->disabled(fn (): bool => JobOpeningsTable::hasApplications($this->getRecord()))
                ->tooltip(fn (): ?string => JobOpeningsTable::hasApplications($this->getRecord())
                    ? 'This job opening has applications and cannot be deleted.'
                    : null),
        ];
    }
}
