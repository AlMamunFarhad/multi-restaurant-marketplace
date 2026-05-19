<?php

namespace Modules\POS\App\Listeners;

use Illuminate\Support\Facades\DB;
use Modules\POS\App\Events\PosOrderCompleted;
use Modules\POS\App\Models\PosShift;
use Modules\POS\App\Models\PosPayment;

class RecalculateShiftExpectedCash
{
    public function handle(PosOrderCompleted $event): void
    {
        DB::transaction(function () use ($event) {
            $payment = PosPayment::query()
                ->where('order_id', $event->orderId)
                ->latest('id')
                ->first();

            if (!$payment || !$payment->pos_shift_id) {
                return;
            }

            $shift = PosShift::query()->where('id', $payment->pos_shift_id)->lockForUpdate()->first();
            if (!$shift || $shift->status !== 'open') {
                return;
            }

            $expectedCash = (float) PosPayment::query()
                ->where('pos_shift_id', $shift->id)
                ->where('status', 'captured')
                ->where('tender_type', 'cash')
                ->sum('amount');

            $refundedCash = (float) \Modules\POS\App\Models\PosRefund::query()
                ->where('pos_shift_id', $shift->id)
                ->where('status', 'processed')
                ->where('refund_method', 'cash')
                ->sum('refund_amount');

            $shift->expected_cash = $expectedCash - $refundedCash + (float) $shift->opening_cash;
            $shift->save();
        });
    }
}

