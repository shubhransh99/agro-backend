<?php

namespace App\Filament\Resources\CatalogCategories\Tables;

use App\Enums\CatalogGroup;
use App\Models\CatalogCategory;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CatalogCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('catalog_group')
                    ->label('Group')
                    ->badge()
                    ->sortable(),
                TextColumn::make('sort_order')
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('catalog_group')
                    ->label('Group')
                    ->options(CatalogGroup::class),
                TernaryFilter::make('is_active')
                    ->label('Active'),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->disabled(fn (CatalogCategory $record): bool => self::isReferenced($record))
                    ->tooltip(fn (CatalogCategory $record): ?string => self::isReferenced($record)
                        ? 'This category is used by catalog items and cannot be deleted.'
                        : null),
            ]);
    }

    public static function isReferenced(CatalogCategory $record): bool
    {
        return $record->hasCatalogItems();
    }
}
