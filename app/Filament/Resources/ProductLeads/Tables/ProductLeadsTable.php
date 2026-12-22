<?php

namespace App\Filament\Resources\ProductLeads\Tables;

use App\Enums\ProductLeadStatus;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductLeadsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('product_name_snapshot')
                    ->label('Product')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('full_name')
                    ->label('Full name')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Submitted')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(ProductLeadStatus::class),
                SelectFilter::make('product')
                    ->relationship(name: 'product', titleAttribute: 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make()
                    ->label('Review'),
            ]);
    }
}
