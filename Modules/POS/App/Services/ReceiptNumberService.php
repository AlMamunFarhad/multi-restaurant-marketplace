<?php

namespace Modules\POS\App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\POS\App\Models\PosReceiptSequence;

class ReceiptNumberService
{
    public function nextForRestaurant(int $restaurantId, ?Carbon $businessDate = null): array
    {
        $businessDate = ($businessDate ?: now())->toDateString();

        return DB::transaction(function () use ($restaurantId, $businessDate) {
            /** @var PosReceiptSequence $sequence */
            $sequence = PosReceiptSequence::query()
                ->where('restaurant_id', $restaurantId)
                ->where('business_date', $businessDate)
                ->lockForUpdate()
                ->first();

            if (!$sequence) {
                $sequence = PosReceiptSequence::query()->create([
                    'restaurant_id' => $restaurantId,
                    'business_date' => $businessDate,
                    'last_number' => 0,
                ]);
            }

            $next = ((int) $sequence->last_number) + 1;
            $sequence->last_number = $next;
            $sequence->save();

            $datePart = now()->format('Ymd');
            $receiptNumber = sprintf('R%s-%s-%05d', $restaurantId, $datePart, $next);

            return [
                'receipt_number' => $receiptNumber,
                'sequence' => $next,
                'business_date' => $businessDate,
            ];
        });
    }
}

