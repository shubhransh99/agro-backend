<?php

namespace App\Filament\Resources\BrandProducts\Pages;

use App\Filament\Resources\BrandProducts\BrandProductResource;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ManageCropSections extends ManageRelatedRecords
{
    protected static string $resource = BrandProductResource::class;

    protected static string $relationship = 'cropSections';

    protected static ?string $relationshipTitle = 'Crop Sections';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Crop Section')
                    ->schema([
                        TextInput::make('crop_name')
                            ->label('Crop Name')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('disease')
                            ->label('Target Pests / Diseases')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('formulation')
                            ->maxLength(255),
                        TextInput::make('dilution')
                            ->maxLength(255),
                        TextInput::make('phi')
                            ->label('PHI')
                            ->maxLength(255),
                    ])
                    ->columns(2),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('crop_name')
                    ->label('Crop Name')
                    ->searchable(),
                TextColumn::make('disease')
                    ->label('Target Pests / Diseases')
                    ->wrap(),
                TextColumn::make('formulation'),
                TextColumn::make('dilution'),
                TextColumn::make('phi')
                    ->label('PHI'),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
