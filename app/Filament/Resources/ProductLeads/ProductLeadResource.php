<?php

namespace App\Filament\Resources\ProductLeads;

use App\Filament\Resources\ProductLeads\Pages\EditProductLead;
use App\Filament\Resources\ProductLeads\Pages\ListProductLeads;
use App\Filament\Resources\ProductLeads\Schemas\ProductLeadForm;
use App\Filament\Resources\ProductLeads\Tables\ProductLeadsTable;
use App\Models\ProductLead;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class ProductLeadResource extends Resource
{
    protected static ?string $model = ProductLead::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static string|UnitEnum|null $navigationGroup = 'Leads';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Product Leads';

    protected static ?string $modelLabel = 'product lead';

    protected static ?string $pluralModelLabel = 'product leads';

    protected static ?string $recordTitleAttribute = 'full_name';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Schema $schema): Schema
    {
        return ProductLeadForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProductLeadsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProductLeads::route('/'),
            'edit' => EditProductLead::route('/{record}/edit'),
        ];
    }
}
