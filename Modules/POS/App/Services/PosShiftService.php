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

    public function openShift(int $restaurantId, int $cashierId, ?int $terminalId, float $openingCash = 0, ?string $cashierName = null, ?string $cashierUserId = null): PosShift
    {
        return DB::transaction(function () use ($restaurantId, $cashierId, $terminalId, $openingCash, $cashierName, $cashierUserId) {
            $existing = $this->shiftRepository->getOpenShiftForCashier($restaurantId, $cashierId);
            if ($existing) {
                return $existing;
            }

            $meta = [];
            if ($cashierUserId) {
                $meta['cashier_user_id'] = $cashierUserId;
            }

            return PosShift::query()->create([
                'restaurant_id' => $restaurantId,
                'pos_terminal_id' => $terminalId,
                'cashier_id' => $cashierId,
                'opened_at' => now(),
                'opening_cash' => $openingCash,
                'status' => 'open',
                'user_name' => $cashierName ?? auth('restaurant')->user()?->name ?? 'Cashier',
                'meta' => !empty($meta) ? $meta : null,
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

