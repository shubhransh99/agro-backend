<?php

namespace App\Filament\Resources\NewsMediaCategories\Pages;

use App\Filament\Resources\NewsMediaCategories\NewsMediaCategoryResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditNewsMediaCategory extends EditRecord
{
    protected static string $resource = NewsMediaCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->disabled(fn (): bool => $this->getRecord()->hasItems())
                ->tooltip(fn (): ?string => $this->getRecord()->hasItems()
                    ? 'This category is used by news posts or events and cannot be deleted.'
                    : null),
        ];
    }
}
