<?php

namespace App\Filament\Resources\Departments\Schemas;

use App\Models\Department;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class DepartmentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Department Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(Department::class, 'name', ignoreRecord: true)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (?string $old, ?string $state, Get $get, Set $set): void {
                                        if (blank($get('slug')) || $get('slug') === Str::slug((string) $old)) {
                                            $set('slug', Str::slug((string) $state));
                                        }
                                    }),
                                TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(Department::class, 'slug', ignoreRecord: true),
                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->minValue(0)
                                    ->helperText('Leave blank to assign the next position.'),
                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true),
                                Textarea::make('description')
                                    ->rows(5)
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }
}
