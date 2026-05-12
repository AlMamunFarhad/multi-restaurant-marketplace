<?php

namespace Modules\SmartChatCommerce\ProductSearch;

use Modules\Product\App\Models\Product;
use Illuminate\Support\Facades\Log;

class ProductSearchService
{
    /**
     * Search products by keyword across all restaurants.
     */
    public function search(string $keyword, ?int $restaurantId = null)
    {
        $langCode = 'en'; // Should ideally be dynamic

        $query = Product::with(['translate_product', 'restaurant', 'offer'])
            ->where('status', 'enable');

        if ($restaurantId) {
            $query->where('restaurant_id', $restaurantId);
        }

        $query->whereHas('translate_product', function ($q) use ($keyword, $langCode) {
            $q->where('name', 'LIKE', "%{$keyword}%")
              ->orWhere('short_description', 'LIKE', "%{$keyword}%");
        });

        return $query->limit(10)->get();
    }

    /**
     * Format product for interactive chat cards.
     */
    public function formatForChat(Product $product)
    {
        $translation = $product->translate_product;
        $rawSizes = json_decode($translation->size ?? '[]', true) ?: [];
        
        $sizes = [];
        foreach ($rawSizes as $name => $price) {
            $sizes[] = [
                'name' => $name,
                'price' => $price
            ];
        }

        return [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->offer_price > 0 ? $product->offer_price : $product->price,
            'original_price' => $product->price,
            'image' => asset($product->thumb_image ?? $product->image),
            'restaurant_name' => $product->restaurant->name ?? 'N/A',
            'restaurant_id' => $product->restaurant_id,
            'sizes' => $sizes,
            'addons' => $product->addons ?? [],
            'has_variants' => !empty($sizes) || !empty($product->addons)
        ];
    }
}
