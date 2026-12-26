<?php

namespace App\Filament\Resources\JobOpenings\Tables;

use App\Enums\EmploymentType;
use App\Enums\JobOpeningStatus;
use App\Enums\WorkMode;
use App\Models\JobOpening;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class JobOpeningsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('department.name')
                    ->label('Department')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->badge()
                    ->sortable(),
                TextColumn::make('work_mode')
                    ->label('Work mode')
                    ->badge()
                    ->sortable(),
                TextColumn::make('employment_type')
                    ->label('Employment')
                    ->badge()
                    ->sortable(),
                TextColumn::make('location')
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('application_deadline')
                    ->label('Deadline')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('published_at')
                    ->label('Published')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('sort_order')
                    ->label('Sort')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('department')
                    ->relationship(name: 'department', titleAttribute: 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('status')
                    ->options(JobOpeningStatus::class),
                SelectFilter::make('work_mode')
                    ->label('Work mode')
                    ->options(WorkMode::class),
                SelectFilter::make('employment_type')
                    ->label('Employment type')
                    ->options(EmploymentType::class),
            ])
            ->defaultSort(fn (Builder $query): Builder => $query
                ->orderBy('sort_order')
                ->orderByDesc('published_at'))
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->disabled(fn (JobOpening $record): bool => self::hasApplications($record))
                    ->tooltip(fn (JobOpening $record): ?string => self::hasApplications($record)
                        ? 'This job opening has applications and cannot be deleted.'
                        : null),
            ]);
    }

    public static function hasApplications(JobOpening $record): bool
    {
        return $record->applications()->exists();
    }
}
