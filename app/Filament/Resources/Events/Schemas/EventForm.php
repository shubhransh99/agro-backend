<?php

namespace App\Filament\Resources\Events\Schemas;

use App\Enums\EventStatus;
use App\Enums\NewsMediaGroup;
use App\Models\Event;
use App\Models\NewsMediaCategory;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Exists;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class EventForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('category_id')
                                    ->label('Category')
                                    ->relationship(
                                        name: 'category',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn (Builder $query, ?Event $record): Builder => $query
                                            ->where('group', NewsMediaGroup::Event->value)
                                            ->where(fn (Builder $query): Builder => $query
                                                ->where('is_active', true)
                                                ->when($record?->category_id, fn (Builder $query, int $categoryId): Builder => $query->orWhereKey($categoryId))),
                                    )
                                    ->exists(
                                        table: NewsMediaCategory::class,
                                        column: 'id',
                                        modifyRuleUsing: fn (Exists $rule): Exists => $rule->where('group', NewsMediaGroup::Event->value),
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                                TextInput::make('title')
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
                                    ->unique(Event::class, 'slug', ignoreRecord: true),
                                TextInput::make('location')
                                    ->maxLength(255)
                                    ->required(fn (Get $get): bool => self::isOutsideDraft($get('status')))
                                    ->helperText('Required outside draft status.'),
                                Textarea::make('excerpt')
                                    ->rows(4)
                                    ->required(fn (Get $get): bool => self::isOutsideDraft($get('status')))
                                    ->helperText('Required outside draft status.')
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Section::make('Featured Image')
                    ->schema([
                        FileUpload::make('featured_image')
                            ->image()
                            ->disk('public')
                            ->directory('news-media/events/featured')
                            ->visibility('public')
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                            ->maxSize(5120)
                            ->required(fn (Get $get): bool => self::isOutsideDraft($get('status')))
                            ->helperText('PNG, JPEG, or WebP up to 5 MB. Required outside draft status.'),
                    ]),

                Section::make('Content')
                    ->schema([
                        RichEditor::make('content')
                            ->required(fn (Get $get): bool => self::isOutsideDraft($get('status')))
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('news-media/events/content')
                            ->fileAttachmentsVisibility('public')
                            ->fileAttachmentsAcceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                            ->fileAttachmentsMaxSize(5120)
                            ->preventFileAttachmentPathTampering()
                            ->saveUploadedFileAttachmentUsing(fn (TemporaryUploadedFile $file): string => $file->storePublicly('news-media/events/content', 'public'))
                            ->helperText('Required outside draft status. Attachments accept PNG, JPEG, or WebP images up to 5 MB.'),
                    ]),

                Section::make('Schedules')
                    ->schema([
                        Repeater::make('schedules')
                            ->relationship()
                            ->schema([
                                DateTimePicker::make('starts_at')
                                    ->label('Starts At')
                                    ->seconds(false)
                                    ->required(),
                                DateTimePicker::make('ends_at')
                                    ->label('Ends At')
                                    ->seconds(false)
                                    ->afterOrEqual('starts_at'),
                            ])
                            ->columns(2)
                            ->orderColumn('sort_order')
                            ->reorderable()
                            ->collapsible()
                            ->required(fn (Get $get): bool => self::isOutsideDraft($get('status')))
                            ->minItems(fn (Get $get): int => self::isOutsideDraft($get('status')) ? 1 : 0)
                            ->itemLabel(fn (array $state): string => filled($state['starts_at'] ?? null) ? (string) $state['starts_at'] : 'Schedule'),
                    ]),

                Section::make('Event Gallery')
                    ->schema([
                        Repeater::make('galleryImages')
                            ->label('Gallery Images')
                            ->relationship()
                            ->schema([
                                FileUpload::make('image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('news-media/events/gallery')
                                    ->visibility('public')
                                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                                    ->maxSize(5120)
                                    ->required(),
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
                                    ->default(false),
                                TextInput::make('event_sort_order')
                                    ->label('Event Sort Order')
                                    ->numeric()
                                    ->minValue(0)
                                    ->helperText('Leave blank to assign the next event position.'),
                                TextInput::make('global_sort_order')
                                    ->label('Global Sort Order')
                                    ->numeric()
                                    ->minValue(0)
                                    ->helperText('Leave blank to assign the next global position when creating a global image.'),
                            ])
                            ->columns(2)
                            ->orderColumn('event_sort_order')
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): string => $state['alt_text'] ?? 'Gallery image'),
                    ]),

                Section::make('Publishing')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('status')
                                    ->options(EventStatus::class)
                                    ->default(EventStatus::Draft->value)
                                    ->required()
                                    ->live(),
                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->minValue(0)
                                    ->helperText('Leave blank to assign the next position.'),
                            ]),
                    ]),
            ]);
    }

    private static function isOutsideDraft(mixed $status): bool
    {
        return ! in_array($status, [null, EventStatus::Draft, EventStatus::Draft->value], true);
    }
}
