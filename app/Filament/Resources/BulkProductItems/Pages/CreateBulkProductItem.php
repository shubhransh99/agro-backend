<?php

namespace App\Filament\Resources\BulkProductItems\Pages;

use App\Filament\Resources\BulkProductItems\BulkProductItemResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBulkProductItem extends CreateRecord
{
    protected static string $resource = BulkProductItemResource::class;
}
