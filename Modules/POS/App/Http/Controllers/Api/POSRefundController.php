<?php

namespace Modules\POS\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Order\App\Models\Order;
use Modules\POS\App\Models\PosRefund;
use Modules\POS\App\Repositories\PosPaymentRepository;

class POSRefundController extends Controller
{
    public function __construct(private readonly PosPaymentRepository $paymentRepository)
    {
    }

    public function store(Request $request, Order $order)
    {
        $data = $request->validate([
            'refund_amount' => 'required|numeric|min:0.01',
            'refund_method' => 'nullable|string|max:50',
            'reason' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($order, $data) {
            $paid = $this->paymentRepository->sumCapturedForOrder($order->id);
            $refundAmount = (float) $data['refund_amount'];

            if ($refundAmount > $paid) {
                throw ValidationException::withMessages(['refund_amount' => 'Refund exceeds paid amount']);
            }

            PosRefund::query()->create([
                'order_id' => $order->id,
                'restaurant_id' => (int) $order->restaurant_id,
                'pos_shift_id' => $order->pos_shift_id,
                'pos_terminal_id' => $order->pos_terminal_id,
                'processed_by' => $order->cashier_id,
                'refund_amount' => $refundAmount,
                'refund_method' => $data['refund_method'] ?? null,
                'status' => 'processed',
                'reason' => $data['reason'] ?? null,
                'processed_at' => now(),
            ]);

            $order->payment_status = 'refunded';
            $order->order_status = 6;
            $order->save();
        });

        return response()->json(['success' => true, 'message' => 'Refund processed']);
    }
}

