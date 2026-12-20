<?php

namespace App\Services\Catalog;

use App\Models\BrandProduct;
use App\Models\ProductContentSection;
use Illuminate\Database\Eloquent\Collection;

class BrandProductShowService
{
    public function __construct(
        private readonly CatalogRichContentSanitizer $sanitizer,
    ) {}

    /**
     * @return array{product: BrandProduct, related_products: Collection<int, BrandProduct>}
     */
    public function get(string $slug): array
    {
        $product = BrandProduct::query()
            ->published()
            ->with([
                'category',
                'activeIngredients',
                'highlights',
                'contentSections',
                'cropSections',
            ])
            ->where('slug', $slug)
            ->firstOrFail();

        $product->contentSections->each(function (ProductContentSection $section): void {
            $section->setAttribute('sanitized_content', $this->sanitizer->sanitize($section->content));
        });

        $relatedProducts = BrandProduct::query()
            ->published()
            ->with('category')
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->getKey())
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return [
            'product' => $product,
            'related_products' => $relatedProducts,
        ];
    }
}
