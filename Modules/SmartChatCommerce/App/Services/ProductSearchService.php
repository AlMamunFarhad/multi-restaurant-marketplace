<?php

namespace Modules\SmartChatCommerce\App\Services;

use Modules\Product\App\Models\Product;
use Modules\Product\App\Models\ProductTranslation;

class ProductSearchService
{
    /**
     * Search products by keyword.
     *
     * @param string $keyword
     * @param int|null $restaurantId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function search(string $keyword, ?int $restaurantId = null)
    {
        $langCode = function_exists('admin_lang') ? admin_lang() : 'en';

        $query = Product::with(['translate_product' => function($q) use ($langCode) {
                $q->where('lang_code', $langCode);
            }, 'restaurant', 'offer'])
            ->where('status', 'enable');

        if ($restaurantId) {
            $query->where('restaurant_id', $restaurantId);
        }

        $query->whereHas('translate_product', function ($q) use ($keyword, $langCode) {
            $q->where('lang_code', $langCode)
              ->where(function($sq) use ($keyword) {
                  $sq->where('name', 'LIKE', "%{$keyword}%")
                    ->orWhere('short_description', 'LIKE', "%{$keyword}%");
              });
        });

        return $query->limit(5)->get();
    }

    /**
     * Format product for chat display.
     *
     * @param Product $product
     * @return array
     */
    public function formatForChat(Product $product)
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'price' => $product->offer_price > 0 ? $product->offer_price : $product->price,
            'original_price' => $product->price,
            'image' => asset($product->image),
            'restaurant' => $product->restaurant->name ?? 'Unknown',
            'restaurant_id' => $product->restaurant_id,
            'addons' => $product->addons,
        ];
    }
}
