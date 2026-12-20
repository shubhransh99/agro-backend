<?php

namespace App\Filament\Resources\CatalogCategories\Pages;

use App\Filament\Resources\CatalogCategories\CatalogCategoryResource;
use App\Filament\Resources\CatalogCategories\Tables\CatalogCategoriesTable;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCatalogCategory extends EditRecord
{
    protected static string $resource = CatalogCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->disabled(fn (): bool => CatalogCategoriesTable::isReferenced($this->getRecord()))
                ->tooltip(fn (): ?string => CatalogCategoriesTable::isReferenced($this->getRecord())
                    ? 'This category is used by catalog items and cannot be deleted.'
                    : null),
        ];
    }
}
