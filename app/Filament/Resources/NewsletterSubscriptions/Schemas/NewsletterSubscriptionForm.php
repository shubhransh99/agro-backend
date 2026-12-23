<?php

namespace App\Filament\Resources\NewsletterSubscriptions\Schemas;

use App\Enums\NewsletterSubscriptionStatus;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class NewsletterSubscriptionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Subscription')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('email')
                                    ->disabled(),
                                Select::make('status')
                                    ->options(NewsletterSubscriptionStatus::class)
                                    ->required(),
                                Toggle::make('terms_accepted')
                                    ->label('Terms accepted')
                                    ->disabled(),
                                TextInput::make('source')
                                    ->disabled(),
                                DateTimePicker::make('subscribed_at')
                                    ->label('Subscribed at')
                                    ->disabled(),
                                DateTimePicker::make('unsubscribed_at')
                                    ->label('Unsubscribed at')
                                    ->disabled(),
                            ]),
                    ]),
                Section::make('Request metadata')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('ip_address')
                                    ->label('IP address')
                                    ->disabled(),
                                DateTimePicker::make('created_at')
                                    ->label('Created at')
                                    ->disabled(),
                                DateTimePicker::make('updated_at')
                                    ->label('Updated at')
                                    ->disabled(),
                                Textarea::make('user_agent')
                                    ->label('User agent')
                                    ->disabled()
                                    ->rows(4)
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->collapsible(),
            ]);
    }
}
