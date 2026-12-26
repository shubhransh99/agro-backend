<?php

namespace App\Filament\Resources\JobOpenings\Schemas;

use App\Enums\EmploymentType;
use App\Enums\JobOpeningStatus;
use App\Enums\WorkMode;
use App\Models\Department;
use App\Models\JobOpening;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class JobOpeningForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('department_id')
                                    ->label('Department')
                                    ->relationship(
                                        name: 'department',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn (Builder $query, ?JobOpening $record): Builder => $query
                                            ->where(fn (Builder $query): Builder => $query
                                                ->where('is_active', true)
                                                ->when($record?->department_id, fn (Builder $query, int $departmentId): Builder => $query->orWhereKey($departmentId))),
                                    )
                                    ->scopedExists(
                                        model: Department::class,
                                        column: 'id',
                                        modifyQueryUsing: fn (Builder $query, ?JobOpening $record): Builder => $query
                                            ->where(fn (Builder $query): Builder => $query
                                                ->where('is_active', true)
                                                ->when($record?->department_id, fn (Builder $query, int $departmentId): Builder => $query->orWhereKey($departmentId))),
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
                                    ->unique(JobOpening::class, 'slug', ignoreRecord: true),
                                Textarea::make('short_description')
                                    ->label('Short description')
                                    ->rows(4)
                                    ->required(fn (Get $get): bool => self::isOutsideDraft($get('status')))
                                    ->helperText('Required outside draft status.')
                                    ->columnSpanFull(),
                            ]),
                    ]),

                Section::make('Location & Employment')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('location')
                                    ->label('Display location')
                                    ->maxLength(255)
                                    ->required(fn (Get $get): bool => self::isOutsideDraft($get('status')))
                                    ->helperText('Required outside draft status.'),
                                TextInput::make('location_city')
                                    ->label('City')
                                    ->maxLength(255),
                                TextInput::make('location_region')
                                    ->label('Region')
                                    ->maxLength(255),
                                TextInput::make('location_country')
                                    ->label('Country code')
                                    ->length(2)
                                    ->alpha()
                                    ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? strtoupper(trim($state)) : null)
                                    ->helperText('Use a two-letter country code, such as IN.'),
                                Select::make('work_mode')
                                    ->label('Work mode')
                                    ->options(WorkMode::class)
                                    ->required(fn (Get $get): bool => self::isOutsideDraft($get('status')))
                                    ->helperText('Required outside draft status.'),
                                Select::make('employment_type')
                                    ->label('Employment type')
                                    ->options(EmploymentType::class)
                                    ->required(fn (Get $get): bool => self::isOutsideDraft($get('status')))
                                    ->helperText('Required outside draft status.'),
                            ]),
                    ]),

                Section::make('Job Content')
                    ->schema([
                        RichEditor::make('overview')
                            ->required(fn (Get $get): bool => self::isOutsideDraft($get('status')))
                            ->toolbarButtons(self::textOnlyToolbarButtons())
                            ->helperText('Required outside draft status. File attachments are disabled.'),
                        RichEditor::make('primary_duties')
                            ->label('Primary duties')
                            ->required(fn (Get $get): bool => self::isOutsideDraft($get('status')))
                            ->toolbarButtons(self::textOnlyToolbarButtons())
                            ->helperText('Required outside draft status. File attachments are disabled.'),
                        RichEditor::make('qualifications')
                            ->required(fn (Get $get): bool => self::isOutsideDraft($get('status')))
                            ->toolbarButtons(self::textOnlyToolbarButtons())
                            ->helperText('Required outside draft status. File attachments are disabled.'),
                    ]),

                Section::make('Publishing & SEO')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('status')
                                    ->options(JobOpeningStatus::class)
                                    ->default(JobOpeningStatus::Draft->value)
                                    ->required()
                                    ->live(),
                                TextInput::make('sort_order')
                                    ->numeric()
                                    ->minValue(0)
                                    ->helperText('Leave blank to assign the next position.'),
                                DateTimePicker::make('published_at')
                                    ->label('Published at')
                                    ->seconds(false)
                                    ->maxDate(now())
                                    ->helperText('Cannot be in the future. Publishing without a date uses the current time.'),
                                DateTimePicker::make('application_deadline')
                                    ->label('Application deadline')
                                    ->seconds(false),
                                TextInput::make('meta_title')
                                    ->label('Meta title')
                                    ->maxLength(255),
                                Textarea::make('meta_description')
                                    ->label('Meta description')
                                    ->rows(4)
                                    ->columnSpanFull(),
                            ]),
                    ]),
            ]);
    }

    /**
     * @return array<int, string|array<int, string>>
     */
    private static function textOnlyToolbarButtons(): array
    {
        return [
            ['bold', 'italic', 'underline', 'strike', 'link'],
            ['h2', 'h3'],
            ['blockquote', 'bulletList', 'orderedList'],
            ['undo', 'redo'],
        ];
    }

    private static function isOutsideDraft(mixed $status): bool
    {
        return ! in_array($status, [null, JobOpeningStatus::Draft, JobOpeningStatus::Draft->value], true);
    }
}
