<?php

namespace App\Http\Resources\Api\V1\Catalog;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;

class ProductCropSectionResource extends ApiResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'crop_name' => $this->crop_name,
            'crop_slug' => $this->crop_slug,
            'disease' => $this->disease,
            'formulation' => $this->formulation,
            'dilution' => $this->dilution,
            'phi' => $this->phi,
        ];
    }
}
