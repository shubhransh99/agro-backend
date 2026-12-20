<?php

namespace App\Filament\Resources\TechnicalGradeItems\Schemas;

use App\Enums\CatalogGroup;
use App\Enums\PublicationStatus;
use App\Models\CatalogCategory;
use App\Models\TechnicalGradeItem;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Exists;

class TechnicalGradeItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Technical Grade Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('category_id')
                                    ->label('Category')
                                    ->relationship(
                                        name: 'category',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn (Builder $query, ?TechnicalGradeItem $record): Builder => $query
                                            ->where('catalog_group', CatalogGroup::TechnicalGrade->value)
                                            ->where(fn (Builder $query): Builder => $query
                                                ->where('is_active', true)
                                                ->when($record?->category_id, fn (Builder $query, int $categoryId): Builder => $query->orWhereKey($categoryId))),
                                    )
                                    ->exists(
                                        table: CatalogCategory::class,
                                        column: 'id',
                                        modifyRuleUsing: fn (Exists $rule): Exists => $rule->where('catalog_group', CatalogGroup::TechnicalGrade->value),
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('class_name')
                                    ->label('Class')
                                    ->maxLength(255),
                                TextInput::make('cas_number')
                                    ->label('CAS Number')
                                    ->maxLength(255),
                                Select::make('status')
                                    ->options(PublicationStatus::class)
                                    ->default(PublicationStatus::Draft->value)
                                    ->required(),
                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0)
                                    ->required(),
                            ]),
                    ]),
            ]);
    }
}
