<?php

namespace App\Filament\Resources\ExportProductItems;

use App\Filament\Resources\ExportProductItems\Pages\CreateExportProductItem;
use App\Filament\Resources\ExportProductItems\Pages\EditExportProductItem;
use App\Filament\Resources\ExportProductItems\Pages\ListExportProductItems;
use App\Filament\Resources\ExportProductItems\Schemas\ExportProductItemForm;
use App\Filament\Resources\ExportProductItems\Tables\ExportProductItemsTable;
use App\Models\ExportProductItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class ExportProductItemResource extends Resource
{
    protected static ?string $model = ExportProductItem::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-globe-alt';

    protected static string|UnitEnum|null $navigationGroup = 'Product Catalog';

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Exports';

    protected static ?string $modelLabel = 'export product';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return ExportProductItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ExportProductItemsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListExportProductItems::route('/'),
            'create' => CreateExportProductItem::route('/create'),
            'edit' => EditExportProductItem::route('/{record}/edit'),
        ];
    }
}
