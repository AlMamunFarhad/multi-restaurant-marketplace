<?php

namespace Modules\POS\App\Services;

use Illuminate\Support\Facades\DB;
use Modules\POS\App\Models\PosShift;
use Modules\POS\App\Repositories\PosShiftRepository;

class PosShiftService
{
    public function __construct(private readonly PosShiftRepository $shiftRepository)
    {
    }

    public function openShift(int $restaurantId, int $cashierId, ?int $terminalId, float $openingCash = 0): PosShift
    {
        return DB::transaction(function () use ($restaurantId, $cashierId, $terminalId, $openingCash) {
            $existing = $this->shiftRepository->getOpenShiftForCashier($restaurantId, $cashierId);
            if ($existing) {
                return $existing;
            }

            return PosShift::query()->create([
                'restaurant_id' => $restaurantId,
                'pos_terminal_id' => $terminalId,
                'cashier_id' => $cashierId,
                'opened_at' => now(),
                'opening_cash' => $openingCash,
                'status' => 'open',
            ]);
        });
    }

    public function closeShift(PosShift $shift, float $closingCash): PosShift
    {
        return DB::transaction(function () use ($shift, $closingCash) {
            if ($shift->status !== 'open') {
                return $shift;
            }

            $shift->closing_cash = $closingCash;
            $shift->closed_at = now();
            $shift->status = 'closed';

            if ($shift->expected_cash !== null) {
                $shift->variance = (float) $closingCash - (float) $shift->expected_cash;
            }

            $shift->save();

            return $shift;
        });
    }
}

