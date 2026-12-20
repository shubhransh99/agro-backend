<?php

namespace App\Http\Resources\Api\V1\Catalog;

use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BrandProductDetailResource extends ApiResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $product = $this->resource['product'];

        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'thumbnail_url' => Storage::disk('public')->url($product->thumbnail_image),
            'msds_url' => $product->msds_path
                ? Storage::disk('public')->url($product->msds_path)
                : null,
            'short_description' => $product->short_description,
            'formulation' => $product->formulation,
            'pack_sizes' => $product->pack_sizes,
            'registration_no' => $product->registration_no,
            'meta_title' => $product->meta_title,
            'meta_description' => $product->meta_description,
            'category' => CatalogCategoryResource::make($product->category),
            'active_ingredients' => ProductActiveIngredientResource::collection($product->activeIngredients),
            'highlights' => ProductHighlightResource::collection($product->highlights),
            'content_sections' => ProductContentSectionResource::collection($product->contentSections),
            'crop_sections' => ProductCropSectionResource::collection($product->cropSections),
            'related_products' => BrandProductListResource::collection($this->resource['related_products']),
        ];
    }
}
