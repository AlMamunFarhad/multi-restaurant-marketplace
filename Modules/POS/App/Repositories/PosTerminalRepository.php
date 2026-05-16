<?php

namespace Modules\POS\App\Repositories;

use Modules\POS\App\Models\PosTerminal;

class PosTerminalRepository
{
    public function activeForRestaurant(int $restaurantId)
    {
        return PosTerminal::query()
            ->where('restaurant_id', $restaurantId)
            ->where('status', 'active')
            ->orderBy('name')
            ->get();
    }

    public function findForRestaurant(int $restaurantId, int $terminalId): ?PosTerminal
    {
        return PosTerminal::query()
            ->where('restaurant_id', $restaurantId)
            ->where('id', $terminalId)
            ->first();
    }
}

