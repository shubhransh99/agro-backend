<?php

namespace App\Http\Resources\Api\V1\Catalog;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;

class TechnicalGradeItemResource extends ApiResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'class_name' => $this->class_name,
            'cas_number' => $this->cas_number,
            'category' => CatalogCategoryResource::make($this->category),
        ];
    }
}
