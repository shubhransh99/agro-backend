<?php

namespace App\Filament\Resources\GalleryImages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class GalleryImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Global Gallery Image')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('event_id')
                                    ->label('Event')
                                    ->relationship('event', 'title')
                                    ->searchable()
                                    ->preload(),
                                FileUpload::make('image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('news-media/gallery')
                                    ->visibility('public')
                                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                                    ->maxSize(5120)
                                    ->required()
                                    ->helperText('PNG, JPEG, or WebP up to 5 MB.'),
                                TextInput::make('alt_text')
                                    ->label('Alternative Text')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('caption')
                                    ->rows(3)
                                    ->columnSpanFull(),
                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true),
                                Toggle::make('show_in_global_gallery')
                                    ->label('Show in Global Gallery')
                                    ->default(true)
                                    ->disabled()
                                    ->dehydrated()
                                    ->dehydrateStateUsing(fn (): bool => true)
                                    ->helperText('Images managed here always remain in the global gallery.'),
                                TextInput::make('event_sort_order')
                                    ->label('Event Sort Order')
                                    ->numeric()
                                    ->minValue(0)
                                    ->helperText('Leave blank to assign the next event position when an event is selected.'),
                                TextInput::make('global_sort_order')
                                    ->label('Global Sort Order')
                                    ->numeric()
                                    ->minValue(0)
                                    ->helperText('Leave blank to assign the next global position.'),
                            ]),
                    ]),
            ]);
    }
}
