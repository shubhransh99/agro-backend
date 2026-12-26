<?php

namespace App\Filament\Resources\Departments\Pages;

use App\Filament\Resources\Departments\DepartmentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDepartment extends CreateRecord
{
    protected ?bool $hasDatabaseTransactions = true;

    protected static string $resource = DepartmentResource::class;
}
