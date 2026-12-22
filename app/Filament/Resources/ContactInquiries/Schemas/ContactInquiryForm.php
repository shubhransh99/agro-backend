<?php

namespace App\Filament\Resources\ContactInquiries\Schemas;

use App\Enums\ContactInquiryStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactInquiryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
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
                            ->options(ContactInquiryStatus::class)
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
