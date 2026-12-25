<?php

namespace App\Filament\Resources\NewsMediaCategories\Tables;

use App\Enums\NewsMediaGroup;
use App\Models\NewsMediaCategory;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class NewsMediaCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('group')
                    ->badge()
                    ->sortable(),
                IconColumn::make('is_active')
                    ->label('Active')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('sort_order')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('group')
                    ->options(NewsMediaGroup::class),
                TernaryFilter::make('is_active')
                    ->label('Active'),
            ])
            ->defaultSort(fn (Builder $query): Builder => $query
                ->orderBy('group')
                ->orderBy('sort_order'))
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->disabled(fn (NewsMediaCategory $record): bool => $record->hasItems())
                    ->tooltip(fn (NewsMediaCategory $record): ?string => $record->hasItems()
                        ? 'This category is used by news posts or events and cannot be deleted.'
                        : null),
            ]);
    }
}
