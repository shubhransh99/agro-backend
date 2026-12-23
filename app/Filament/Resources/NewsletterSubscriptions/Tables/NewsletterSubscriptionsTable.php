<?php

namespace App\Filament\Resources\NewsletterSubscriptions\Tables;

use App\Enums\NewsletterSubscriptionStatus;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class NewsletterSubscriptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('email')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('source')
                    ->sortable(),
                TextColumn::make('subscribed_at')
                    ->label('Subscribed at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('unsubscribed_at')
                    ->label('Unsubscribed at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options(NewsletterSubscriptionStatus::class),
            ])
            ->defaultSort('subscribed_at', 'desc')
            ->recordActions([
                EditAction::make()
                    ->label('Review'),
            ]);
    }
}
