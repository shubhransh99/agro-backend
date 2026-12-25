<?php

namespace App\Filament\Resources\NewsMediaCategories\Schemas;

use App\Enums\NewsMediaGroup;
use App\Models\NewsMediaCategory;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Unique;

class NewsMediaCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Category Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('group')
                                    ->options(NewsMediaGroup::class)
                                    ->required()
                                    ->live()
                                    ->disabled(fn (?NewsMediaCategory $record): bool => $record?->hasItems() ?? false)
                                    ->helperText('The group cannot be changed after news posts or events use this category.'),
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (?string $old, ?string $state, Get $get, Set $set): void {
                                        if (blank($get('slug')) || $get('slug') === Str::slug((string) $old)) {
                                            $set('slug', Str::slug((string) $state));
                                        }
                                    }),
                                TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(
                                        table: NewsMediaCategory::class,
                                        column: 'slug',
                                        ignoreRecord: true,
                                        modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule->where('group', $get('group')),
                                    ),
                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->minValue(0)
                                    ->helperText('Leave blank to assign the next position in this group.'),
                                Textarea::make('description')
                                    ->rows(4)
                                    ->columnSpanFull(),
                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true),
                            ]),
                    ]),
            ]);
    }
}
