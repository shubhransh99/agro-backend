<?php

namespace App\Filament\Resources\Departments\Pages;

use App\Filament\Resources\Departments\DepartmentResource;
use App\Filament\Resources\Departments\Tables\DepartmentsTable;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditDepartment extends EditRecord
{
    protected ?bool $hasDatabaseTransactions = true;

    protected static string $resource = DepartmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->disabled(fn (): bool => DepartmentsTable::isReferenced($this->getRecord()))
                ->tooltip(fn (): ?string => DepartmentsTable::isReferenced($this->getRecord())
                    ? 'This department has job openings and cannot be deleted.'
                    : null),
        ];
    }
}
