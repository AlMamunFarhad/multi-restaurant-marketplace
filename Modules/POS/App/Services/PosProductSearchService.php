<?php

namespace Modules\POS\App\Services;

use Illuminate\Database\Eloquent\Builder;
use Modules\Product\App\Models\Product;

class PosProductSearchService
{
    public function search(int $restaurantId, ?string $query = null, int $limit = 20, int $page = 1)
    {
        $queryBuilder = Product::query()
            ->select(['id', 'slug', 'image', 'restaurant_id', 'price', 'status'])
            ->with(['translate_product', 'product_translate_lang'])
            ->where('restaurant_id', $restaurantId)
            ->whereIn('status', ['enable', 'active']);

        if ($query) {
            $q = trim($query);
            $queryBuilder->where(function (Builder $builder) use ($q) {
                $builder->where('slug', 'like', "%{$q}%")
                    ->orWhereHas('translate_product', function (Builder $t) use ($q) {
                        $t->where('name', 'like', "%{$q}%");
                    })
                    ->orWhereHas('product_translate_lang', function (Builder $t) use ($q) {
                        $t->where('name', 'like', "%{$q}%");
                    });
            });
        }

        $offset = max(0, ($page - 1) * $limit);

        return $queryBuilder
            ->latest('id')
            ->offset($offset)
            ->limit(max(1, min(100, $limit)))
            ->get();
    }
}
