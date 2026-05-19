<?php

namespace Modules\POS\App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Order\App\Models\Order;
use Modules\POS\App\Models\PosRefund;
use Modules\POS\App\Repositories\PosPaymentRepository;
use Modules\POS\App\Repositories\PosShiftRepository;

class POSRefundController extends POSBaseController
{
    public function __construct(
        private readonly PosShiftRepository $shiftRepository,
        private readonly PosPaymentRepository $paymentRepository
    ) {
    }

    public function index()
    {
        return view('pos::refund.index');
    }

    public function store(Request $request, Order $order): RedirectResponse
    {
        $restaurant = $this->restaurant();
        abort_unless((int) $order->restaurant_id === (int) $restaurant->id, 404);

        $data = $request->validate([
            'refund_amount' => 'required|numeric|min:0.01',
            'refund_method' => 'nullable|string|max:50',
            'reason' => 'nullable|string|max:255',
        ]);

        $cashierId = $this->cashierId();
        $openShift = $this->shiftRepository->getOpenShiftForCashier($restaurant->id, $cashierId);

        DB::transaction(function () use ($order, $restaurant, $cashierId, $openShift, $data) {
            $paid = $this->paymentRepository->sumCapturedForOrder($order->id);
            $refundAmount = (float) $data['refund_amount'];

            if ($refundAmount > $paid) {
                throw ValidationException::withMessages(['refund_amount' => 'Refund exceeds paid amount']);
            }

            PosRefund::query()->create([
                'order_id' => $order->id,
                'restaurant_id' => $restaurant->id,
                'pos_shift_id' => $openShift?->id,
                'pos_terminal_id' => $order->pos_terminal_id,
                'processed_by' => $cashierId,
                'refund_amount' => $refundAmount,
                'refund_method' => $data['refund_method'] ?? null,
                'status' => 'processed',
                'reason' => $data['reason'] ?? null,
                'processed_at' => now(),
            ]);

            $order->payment_status = 'refunded';
            $order->order_status = 6; // align with existing "cancel" style status in dashboards
            $order->save();

            if ($openShift) {
                $expectedCash = (float) \Modules\POS\App\Models\PosPayment::query()
                    ->where('pos_shift_id', $openShift->id)
                    ->where('status', 'captured')
                    ->where('tender_type', 'cash')
                    ->sum('amount');

                $refundedCash = (float) PosRefund::query()
                    ->where('pos_shift_id', $openShift->id)
                    ->where('status', 'processed')
                    ->where('refund_method', 'cash')
                    ->sum('refund_amount');

                $openShift->expected_cash = $expectedCash - $refundedCash + (float) $openShift->opening_cash;
                $openShift->save();
            }
        });

        return redirect()->route('pos.orders.show', $order->id)->with(['message' => 'Refund processed', 'alert-type' => 'success']);
    }
}

