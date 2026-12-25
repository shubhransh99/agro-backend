<?php

namespace App\Filament\Resources\NewsMediaCategories;

use App\Filament\Resources\NewsMediaCategories\Pages\CreateNewsMediaCategory;
use App\Filament\Resources\NewsMediaCategories\Pages\EditNewsMediaCategory;
use App\Filament\Resources\NewsMediaCategories\Pages\ListNewsMediaCategories;
use App\Filament\Resources\NewsMediaCategories\Schemas\NewsMediaCategoryForm;
use App\Filament\Resources\NewsMediaCategories\Tables\NewsMediaCategoriesTable;
use App\Models\NewsMediaCategory;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class NewsMediaCategoryResource extends Resource
{
    protected static ?string $model = NewsMediaCategory::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static string|UnitEnum|null $navigationGroup = 'News & Media';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Category Management';

    protected static ?string $modelLabel = 'news or event category';

    protected static ?string $pluralModelLabel = 'News & Event Categories';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return NewsMediaCategoryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return NewsMediaCategoriesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListNewsMediaCategories::route('/'),
            'create' => CreateNewsMediaCategory::route('/create'),
            'edit' => EditNewsMediaCategory::route('/{record}/edit'),
        ];
    }
}
