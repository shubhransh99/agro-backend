<?php

namespace App\Filament\Resources\ExportProductItems\Schemas;

use App\Enums\CatalogGroup;
use App\Enums\PublicationStatus;
use App\Models\CatalogCategory;
use App\Models\ExportProductItem;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Exists;

class ExportProductItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Export Product Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('category_id')
                                    ->label('Category')
                                    ->relationship(
                                        name: 'category',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn (Builder $query, ?ExportProductItem $record): Builder => $query
                                            ->where('catalog_group', CatalogGroup::Exports->value)
                                            ->where(fn (Builder $query): Builder => $query
                                                ->where('is_active', true)
                                                ->when($record?->category_id, fn (Builder $query, int $categoryId): Builder => $query->orWhereKey($categoryId))),
                                    )
                                    ->exists(
                                        table: CatalogCategory::class,
                                        column: 'id',
                                        modifyRuleUsing: fn (Exists $rule): Exists => $rule->where('catalog_group', CatalogGroup::Exports->value),
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('active_ingredient')
                                    ->rows(3)
                                    ->columnSpanFull(),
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
