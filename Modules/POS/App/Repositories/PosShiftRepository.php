<?php

namespace Modules\POS\App\Repositories;

use Modules\POS\App\Models\PosShift;

class PosShiftRepository
{
    public function getOpenShiftForCashier(int $restaurantId, int $cashierId): ?PosShift
    {
        return PosShift::query()
            ->where('restaurant_id', $restaurantId)
            ->where('cashier_id', $cashierId)
            ->where('status', 'open')
            ->latest('opened_at')
            ->first();
    }

    public function getOpenShiftForTerminal(int $restaurantId, ?int $terminalId): ?PosShift
    {
        if (!$terminalId) {
            return null;
        }

        return PosShift::query()
            ->where('restaurant_id', $restaurantId)
            ->where('pos_terminal_id', $terminalId)
            ->where('status', 'open')
            ->latest('opened_at')
            ->first();
    }
}

