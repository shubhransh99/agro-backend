<?php

namespace App\Filament\Resources\BulkProductItems;

use App\Filament\Resources\BulkProductItems\Pages\CreateBulkProductItem;
use App\Filament\Resources\BulkProductItems\Pages\EditBulkProductItem;
use App\Filament\Resources\BulkProductItems\Pages\ListBulkProductItems;
use App\Filament\Resources\BulkProductItems\Schemas\BulkProductItemForm;
use App\Filament\Resources\BulkProductItems\Tables\BulkProductItemsTable;
use App\Models\BulkProductItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class BulkProductItemResource extends Resource
{
    protected static ?string $model = BulkProductItem::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-archive-box';

    protected static string|UnitEnum|null $navigationGroup = 'Product Catalog';

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Bulk Products';

    protected static ?string $modelLabel = 'bulk product';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return BulkProductItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BulkProductItemsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBulkProductItems::route('/'),
            'create' => CreateBulkProductItem::route('/create'),
            'edit' => EditBulkProductItem::route('/{record}/edit'),
        ];
    }
}
