<?php

namespace App\Filament\Resources\JobApplications\Schemas;

use App\Enums\JobApplicationStatus;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class JobApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Application')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('reference')
                                    ->disabled(),
                                TextInput::make('job_opening_id')
                                    ->label('Current job ID')
                                    ->disabled(),
                                TextInput::make('job_title_snapshot')
                                    ->label('Job title snapshot')
                                    ->disabled(),
                                TextInput::make('department_name_snapshot')
                                    ->label('Department snapshot')
                                    ->disabled(),
                                TextInput::make('full_name')
                                    ->label('Full name')
                                    ->disabled(),
                                TextInput::make('email')
                                    ->disabled(),
                                TextInput::make('phone')
                                    ->disabled(),
                                Toggle::make('terms_accepted')
                                    ->label('Consent accepted')
                                    ->disabled(),
                                Textarea::make('cover_letter')
                                    ->label('Cover letter')
                                    ->rows(8)
                                    ->disabled()
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Section::make('Resume Metadata')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('resume_original_name')
                                    ->label('Original filename')
                                    ->disabled(),
                                TextInput::make('resume_mime_type')
                                    ->label('MIME type')
                                    ->disabled(),
                                TextInput::make('resume_size')
                                    ->label('Size')
                                    ->suffix('bytes')
                                    ->disabled(),
                            ]),
                    ]),

                Section::make('Review')
                    ->schema([
                        Select::make('status')
                            ->options(JobApplicationStatus::class)
                            ->required(),
                        Textarea::make('internal_notes')
                            ->label('Internal notes')
                            ->rows(8)
                            ->columnSpanFull(),
                    ]),

                Section::make('Request Metadata')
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
                                    ->rows(4)
                                    ->disabled()
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }
}
