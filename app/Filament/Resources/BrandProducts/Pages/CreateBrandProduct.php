<?php

namespace App\Filament\Resources\BrandProducts\Pages;

use App\Enums\PublicationStatus;
use App\Filament\Resources\BrandProducts\BrandProductResource;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Validation\ValidationException;

class CreateBrandProduct extends CreateRecord
{
    protected static string $resource = BrandProductResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (! in_array(
            $data['status'] ?? null,
            [PublicationStatus::Published, PublicationStatus::Published->value],
            true,
        )) {
            return $data;
        }

        $errors = [];

        if (blank($data['thumbnail_image'] ?? null)) {
            $errors['data.thumbnail_image'] = 'A thumbnail is required before publishing.';
        }

        if (blank($data['msds_path'] ?? null)) {
            $errors['data.msds_path'] = 'An MSDS PDF is required before publishing.';
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return $data;
    }
}
