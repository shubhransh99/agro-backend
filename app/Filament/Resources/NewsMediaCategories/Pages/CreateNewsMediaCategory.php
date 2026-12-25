<?php

namespace App\Filament\Resources\NewsMediaCategories\Pages;

use App\Filament\Resources\NewsMediaCategories\NewsMediaCategoryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateNewsMediaCategory extends CreateRecord
{
    protected static string $resource = NewsMediaCategoryResource::class;
}
