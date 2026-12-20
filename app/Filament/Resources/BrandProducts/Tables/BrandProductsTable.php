<?php

namespace App\Filament\Resources\BrandProducts\Tables;

use App\Enums\CatalogGroup;
use App\Enums\PublicationStatus;
use App\Filament\Resources\BrandProducts\BrandProductResource;
use App\Models\BrandProduct;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BrandProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('thumbnail_image')
                    ->label('Thumbnail')
                    ->disk('public')
                    ->square(),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Category')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('sort_order')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->relationship(
                        name: 'category',
                        titleAttribute: 'name',
                        modifyQueryUsing: fn (Builder $query): Builder => $query
                            ->where('catalog_group', CatalogGroup::BrandProducts->value),
                    )
                    ->searchable()
                    ->preload(),
                SelectFilter::make('status')
                    ->options(PublicationStatus::class),
            ])
            ->defaultSort('sort_order')
            ->recordActions([
                Action::make('cropSections')
                    ->label('Crop Sections')
                    ->icon('heroicon-o-rectangle-stack')
                    ->url(fn (BrandProduct $record): string => BrandProductResource::getUrl('crop-sections', [
                        'record' => $record,
                    ])),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
