<?php

namespace Modules\POS\App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Order\App\Models\Order;
use Modules\POS\App\Repositories\PosShiftRepository;
use Modules\POS\App\Repositories\PosTerminalRepository;
use Modules\POS\App\Services\PosCheckoutService;
use Modules\POS\App\Services\PosProductSearchService;

class POSOrderController extends POSBaseController
{
    public function __construct(
        private readonly PosProductSearchService $productSearch,
        private readonly PosCheckoutService $checkoutService,
        private readonly PosShiftRepository $shiftRepository,
        private readonly PosTerminalRepository $terminalRepository
    ) {
    }

    public function create(Request $request)
    {
        $restaurant = $this->restaurant();
        $cashierId = $this->cashierId();

        $openShift = $this->shiftRepository->getOpenShiftForCashier($restaurant->id, $cashierId);
        $terminals = $this->terminalRepository->activeForRestaurant($restaurant->id);

        $q = $request->query('q');
        $products = $this->productSearch->search($restaurant->id, $q, 25);

        return view('pos::sale.create', compact('openShift', 'terminals', 'products', 'q'));
    }

    public function store(Request $request): RedirectResponse
    {
        $restaurant = $this->restaurant();
        $cashierId = $this->cashierId();
        $openShift = $this->shiftRepository->getOpenShiftForCashier($restaurant->id, $cashierId);

        if (!$openShift) {
            return back()->with(['message' => 'Open a shift first', 'alert-type' => 'error']);
        }

        $payload = $request->validate([
            'pos_terminal_id' => 'nullable|integer',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer',
            'items.*.qty' => 'required|integer|min:1',
            'items.*.size' => 'nullable|array',
            'items.*.addons' => 'nullable|array',
            'items.*.total' => 'required|numeric|min:0',
            'payments' => 'required|array|min:1',
            'payments.*.tender_type' => 'required|string|max:50',
            'payments.*.amount' => 'required|numeric|min:0.01',
            'payments.*.reference' => 'nullable|string|max:255',
            'totals' => 'required|array',
            'totals.subtotal' => 'required|numeric|min:0',
            'totals.vat' => 'nullable|numeric|min:0',
            'totals.discount_amount' => 'nullable|numeric|min:0',
            'totals.delivery_charge' => 'nullable|numeric|min:0',
            'totals.grand_total' => 'required|numeric|min:0.01',
        ]);

        $terminalId = $payload['pos_terminal_id'] ? (int) $payload['pos_terminal_id'] : null;
        if ($terminalId) {
            $terminal = $this->terminalRepository->findForRestaurant($restaurant->id, $terminalId);
            if (!$terminal) {
                return back()->with(['message' => 'Invalid terminal', 'alert-type' => 'error']);
            }
        }

        $order = $this->checkoutService->checkout([
            'restaurant_id' => $restaurant->id,
            'cashier_id' => $cashierId,
            'pos_shift_id' => $openShift->id,
            'pos_terminal_id' => $terminalId ?? $openShift->pos_terminal_id,
            'items' => $payload['items'],
            'payments' => $payload['payments'],
            'totals' => $payload['totals'],
            'order_type' => 'pickup',
            'delivery_day' => now()->toDateString(),
            'time_slot_id' => 0,
        ]);

        return redirect()->route('pos.orders.receipt', $order->id)->with(['message' => 'Sale completed', 'alert-type' => 'success']);
    }

    public function show(Order $order)
    {
        $restaurant = $this->restaurant();
        abort_unless((int) $order->restaurant_id === (int) $restaurant->id, 404);

        $order->load(['items.product']);

        return view('pos::orders.show', compact('order'));
    }

    public function receipt(Order $order)
    {
        $restaurant = $this->restaurant();
        abort_unless((int) $order->restaurant_id === (int) $restaurant->id, 404);

        $order->load(['items.product']);

        return view('pos::receipt.thermal', compact('order', 'restaurant'));
    }
}

