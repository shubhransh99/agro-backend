<?php

namespace App\Filament\Resources\BrandProducts;

use App\Filament\Resources\BrandProducts\Pages\CreateBrandProduct;
use App\Filament\Resources\BrandProducts\Pages\EditBrandProduct;
use App\Filament\Resources\BrandProducts\Pages\ListBrandProducts;
use App\Filament\Resources\BrandProducts\Pages\ManageCropSections;
use App\Filament\Resources\BrandProducts\Schemas\BrandProductForm;
use App\Filament\Resources\BrandProducts\Tables\BrandProductsTable;
use App\Models\BrandProduct;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class BrandProductResource extends Resource
{
    protected static ?string $model = BrandProduct::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static string|UnitEnum|null $navigationGroup = 'Product Catalog';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return BrandProductForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BrandProductsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBrandProducts::route('/'),
            'create' => CreateBrandProduct::route('/create'),
            'edit' => EditBrandProduct::route('/{record}/edit'),
            'crop-sections' => ManageCropSections::route('/{record}/crop-sections'),
        ];
    }
}
