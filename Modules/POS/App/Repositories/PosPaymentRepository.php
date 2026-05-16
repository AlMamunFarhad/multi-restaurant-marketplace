<?php

namespace Modules\POS\App\Repositories;

use Modules\POS\App\Models\PosPayment;

class PosPaymentRepository
{
    public function sumCapturedForOrder(int $orderId): float
    {
        return (float) PosPayment::query()
            ->where('order_id', $orderId)
            ->where('status', 'captured')
            ->sum('amount');
    }
}

