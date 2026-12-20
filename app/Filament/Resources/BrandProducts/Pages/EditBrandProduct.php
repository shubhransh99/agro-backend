<?php

namespace App\Filament\Resources\BrandProducts\Pages;

use App\Enums\PublicationStatus;
use App\Filament\Resources\BrandProducts\BrandProductResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Validation\ValidationException;

class EditBrandProduct extends EditRecord
{
    protected static string $resource = BrandProductResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeSave(array $data): array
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
