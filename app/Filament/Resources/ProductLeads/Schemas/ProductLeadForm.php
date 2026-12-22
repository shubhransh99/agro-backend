<?php

namespace App\Filament\Resources\ProductLeads\Schemas;

use App\Enums\ProductLeadStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductLeadForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('product_name_snapshot')
                                    ->label('Product at submission')
                                    ->disabled(),
                                TextInput::make('product_id')
                                    ->label('Current product ID')
                                    ->disabled(),
                            ]),
                    ]),
                Section::make('Submission')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('full_name')
                                    ->label('Full name')
                                    ->disabled(),
                                TextInput::make('email')
                                    ->disabled(),
                                Textarea::make('message')
                                    ->disabled()
                                    ->rows(8)
                                    ->columnSpanFull(),
                                Toggle::make('terms_accepted')
                                    ->label('Terms accepted')
                                    ->disabled(),
                            ]),
                    ]),
                Section::make('Workflow')
                    ->schema([
                        Select::make('status')
                            ->options(ProductLeadStatus::class)
                            ->required(),
                        Textarea::make('internal_notes')
                            ->label('Internal notes')
                            ->rows(6)
                            ->columnSpanFull(),
                    ]),
                Section::make('Request metadata')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('ip_address')
                                    ->label('IP address')
                                    ->disabled(),
                                TextInput::make('created_at')
                                    ->label('Submitted at')
                                    ->disabled(),
                                Textarea::make('user_agent')
                                    ->label('User agent')
                                    ->disabled()
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }
}
