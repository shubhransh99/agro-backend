<?php

namespace App\Filament\Resources\ContactInquiries\Pages;

use App\Filament\Resources\ContactInquiries\ContactInquiryResource;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Arr;

class EditContactInquiry extends EditRecord
{
    protected static string $resource = ContactInquiryResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return Arr::only($data, [
            'status',
            'internal_notes',
        ]);
    }
}
