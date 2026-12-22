<?php

namespace App\Filament\Resources\ProductLeads\Pages;

use App\Filament\Resources\ProductLeads\ProductLeadResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Arr;

class EditProductLead extends EditRecord
{
    protected static string $resource = ProductLeadResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return Arr::only($data, [
            'status',
            'internal_notes',
        ]);
    }
}
