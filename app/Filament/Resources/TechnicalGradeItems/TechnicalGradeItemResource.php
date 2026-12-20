<?php

namespace App\Filament\Resources\TechnicalGradeItems;

use App\Filament\Resources\TechnicalGradeItems\Pages\CreateTechnicalGradeItem;
use App\Filament\Resources\TechnicalGradeItems\Pages\EditTechnicalGradeItem;
use App\Filament\Resources\TechnicalGradeItems\Pages\ListTechnicalGradeItems;
use App\Filament\Resources\TechnicalGradeItems\Schemas\TechnicalGradeItemForm;
use App\Filament\Resources\TechnicalGradeItems\Tables\TechnicalGradeItemsTable;
use App\Models\TechnicalGradeItem;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use UnitEnum;

class TechnicalGradeItemResource extends Resource
{
    protected static ?string $model = TechnicalGradeItem::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-beaker';

    protected static string|UnitEnum|null $navigationGroup = 'Product Catalog';

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Technical Grade';

    protected static ?string $modelLabel = 'technical grade item';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return TechnicalGradeItemForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TechnicalGradeItemsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTechnicalGradeItems::route('/'),
            'create' => CreateTechnicalGradeItem::route('/create'),
            'edit' => EditTechnicalGradeItem::route('/{record}/edit'),
        ];
    }
}
