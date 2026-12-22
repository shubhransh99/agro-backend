<?php

namespace App\Filament\Resources\ProductLeads\Pages;

use App\Filament\Resources\ProductLeads\ProductLeadResource;
use Filament\Resources\Pages\ListRecords;

class ListProductLeads extends ListRecords
{
    protected static string $resource = ProductLeadResource::class;
}
