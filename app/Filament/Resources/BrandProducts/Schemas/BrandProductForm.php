<?php

namespace App\Filament\Resources\BrandProducts\Schemas;

use App\Enums\CatalogGroup;
use App\Enums\ProductHighlightType;
use App\Enums\PublicationStatus;
use App\Models\BrandProduct;
use App\Models\CatalogCategory;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Exists;

class BrandProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Core Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('category_id')
                                    ->label('Category')
                                    ->relationship(
                                        name: 'category',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn (Builder $query, ?BrandProduct $record): Builder => $query
                                            ->where('catalog_group', CatalogGroup::BrandProducts->value)
                                            ->where(fn (Builder $query): Builder => $query
                                                ->where('is_active', true)
                                                ->when($record?->category_id, fn (Builder $query, int $categoryId): Builder => $query->orWhereKey($categoryId))),
                                    )
                                    ->exists(
                                        table: CatalogCategory::class,
                                        column: 'id',
                                        modifyRuleUsing: fn (Exists $rule): Exists => $rule->where('catalog_group', CatalogGroup::BrandProducts->value),
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->required(),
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
                                    ->unique(BrandProduct::class, 'slug', ignoreRecord: true),
                                FileUpload::make('thumbnail_image')
                                    ->label('Thumbnail')
                                    ->image()
                                    ->disk('public')
                                    ->directory('products/thumbnails')
                                    ->visibility('public')
                                    ->maxSize(5120)
                                    ->required(fn (Get $get): bool => in_array(
                                        $get('status'),
                                        [PublicationStatus::Published, PublicationStatus::Published->value],
                                        true,
                                    ))
                                    ->helperText('Required before this product can be published.'),
                                Textarea::make('short_description')
                                    ->rows(4)
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Section::make('Composition & Packaging')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('formulation')
                                    ->maxLength(255),
                                TextInput::make('registration_no')
                                    ->label('Registration Number')
                                    ->maxLength(255),
                                TagsInput::make('pack_sizes')
                                    ->label('Pack Sizes')
                                    ->placeholder('Add a pack size')
                                    ->columnSpanFull(),
                            ]),
                        Repeater::make('activeIngredients')
                            ->label('Active Ingredients')
                            ->relationship()
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('concentration')
                                    ->maxLength(255),
                            ])
                            ->columns(2)
                            ->orderColumn('sort_order')
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): string => $state['name'] ?? 'Active ingredient')
                            ->columnSpanFull(),
                    ]),

                Section::make('Features & Advantages')
                    ->schema([
                        Repeater::make('highlights')
                            ->relationship()
                            ->schema([
                                Select::make('type')
                                    ->options(ProductHighlightType::class)
                                    ->required(),
                                TextInput::make('title')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('description')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ])
                            ->columns(2)
                            ->orderColumn('sort_order')
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): string => $state['title'] ?? 'Feature or advantage'),
                    ]),

                Section::make('Technical Content')
                    ->schema([
                        Repeater::make('contentSections')
                            ->label('Content Sections')
                            ->relationship()
                            ->schema([
                                TextInput::make('heading')
                                    ->required()
                                    ->maxLength(255),
                                RichEditor::make('content')
                                    ->required()
                                    ->columnSpanFull(),
                            ])
                            ->orderColumn('sort_order')
                            ->reorderable()
                            ->collapsible()
                            ->itemLabel(fn (array $state): string => $state['heading'] ?? 'Technical section'),
                    ]),

                Section::make('MSDS')
                    ->schema([
                        FileUpload::make('msds_path')
                            ->label('MSDS PDF')
                            ->disk('public')
                            ->directory('products/msds')
                            ->visibility('public')
                            ->acceptedFileTypes(['application/pdf'])
                            ->maxSize(10240)
                            ->downloadable()
                            ->openable()
                            ->required(fn (Get $get): bool => in_array(
                                $get('status'),
                                [PublicationStatus::Published, PublicationStatus::Published->value],
                                true,
                            ))
                            ->helperText('Required before this product can be published.'),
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
                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0)
                                    ->required(),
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
}
