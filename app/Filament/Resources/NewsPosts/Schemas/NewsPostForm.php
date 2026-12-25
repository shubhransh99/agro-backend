<?php

namespace App\Filament\Resources\NewsPosts\Schemas;

use App\Enums\NewsMediaGroup;
use App\Enums\PublicationStatus;
use App\Models\NewsMediaCategory;
use App\Models\NewsPost;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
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

class NewsPostForm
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
                                        modifyQueryUsing: fn (Builder $query, ?NewsPost $record): Builder => $query
                                            ->where('group', NewsMediaGroup::News->value)
                                            ->where(fn (Builder $query): Builder => $query
                                                ->where('is_active', true)
                                                ->when($record?->category_id, fn (Builder $query, int $categoryId): Builder => $query->orWhereKey($categoryId))),
                                    )
                                    ->exists(
                                        table: NewsMediaCategory::class,
                                        column: 'id',
                                        modifyRuleUsing: fn (Exists $rule): Exists => $rule->where('group', NewsMediaGroup::News->value),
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
                                    ->unique(NewsPost::class, 'slug', ignoreRecord: true),
                                Textarea::make('excerpt')
                                    ->rows(4)
                                    ->required(fn (Get $get): bool => self::isPublished($get('status')))
                                    ->helperText('Required before publishing.')
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Section::make('Media & Author')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                FileUpload::make('featured_image')
                                    ->label('Featured Image')
                                    ->image()
                                    ->disk('public')
                                    ->directory('news-media/news/featured')
                                    ->visibility('public')
                                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                                    ->maxSize(5120)
                                    ->required(fn (Get $get): bool => self::isPublished($get('status')))
                                    ->helperText('PNG, JPEG, or WebP up to 5 MB. Required before publishing.'),
                                FileUpload::make('author_avatar')
                                    ->label('Author Avatar')
                                    ->image()
                                    ->disk('public')
                                    ->directory('news-media/news/authors')
                                    ->visibility('public')
                                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                                    ->maxSize(2048)
                                    ->helperText('PNG, JPEG, or WebP up to 2 MB.'),
                                TextInput::make('author_name')
                                    ->label('Author Name')
                                    ->maxLength(255)
                                    ->required(fn (Get $get): bool => self::isPublished($get('status')))
                                    ->helperText('Required before publishing.'),
                            ]),
                    ]),

                Section::make('Content')
                    ->schema([
                        RichEditor::make('content')
                            ->required(fn (Get $get): bool => self::isPublished($get('status')))
                            ->fileAttachmentsDisk('public')
                            ->fileAttachmentsDirectory('news-media/news/content')
                            ->fileAttachmentsVisibility('public')
                            ->fileAttachmentsAcceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                            ->fileAttachmentsMaxSize(5120)
                            ->preventFileAttachmentPathTampering()
                            ->saveUploadedFileAttachmentUsing(fn (TemporaryUploadedFile $file): string => $file->storePublicly('news-media/news/content', 'public'))
                            ->helperText('Required before publishing. Attachments accept PNG, JPEG, or WebP images up to 5 MB.'),
                    ]),

                Section::make('Publishing & SEO')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('status')
                                    ->options(PublicationStatus::class)
                                    ->default(PublicationStatus::Draft->value)
                                    ->required()
                                    ->live(),
                                Toggle::make('is_featured')
                                    ->label('Featured')
                                    ->default(false),
                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->minValue(0)
                                    ->helperText('Leave blank to assign the next position.'),
                                DateTimePicker::make('published_at')
                                    ->label('Published At')
                                    ->seconds(false)
                                    ->maxDate(now())
                                    ->helperText('Cannot be in the future. Filled automatically on first publication when blank.'),
                                TextInput::make('read_time_minutes')
                                    ->label('Read Time (minutes)')
                                    ->disabled()
                                    ->helperText('Calculated automatically from the content.'),
                                TextInput::make('meta_title')
                                    ->label('Meta Title')
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                Textarea::make('meta_description')
                                    ->label('Meta Description')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }

    private static function isPublished(mixed $status): bool
    {
        return in_array($status, [PublicationStatus::Published, PublicationStatus::Published->value], true);
    }
}
