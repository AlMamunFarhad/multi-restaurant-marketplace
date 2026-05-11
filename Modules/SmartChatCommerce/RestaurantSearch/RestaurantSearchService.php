<?php

namespace Modules\SmartChatCommerce\RestaurantSearch;

use Modules\Restaurant\App\Models\Restaurant;

class RestaurantSearchService
{
    /**
     * Search restaurants by name or keyword.
     */
    public function search(string $keyword)
    {
        return Restaurant::where('name', 'LIKE', "%{$keyword}%")
            ->where('status', 'active')
            ->limit(5)
            ->get();
    }

    /**
     * Format restaurant for chat cards.
     */
    public function formatForChat(Restaurant $restaurant)
    {
        return [
            'id' => $restaurant->id,
            'name' => $restaurant->name,
            'image' => asset($restaurant->logo),
            'rating' => $restaurant->avg_rating,
            'address' => $restaurant->address,
            'open_status' => $restaurant->open_status
        ];
    }
}
