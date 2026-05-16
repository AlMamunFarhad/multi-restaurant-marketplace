<?php

namespace Modules\POS\App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\POS\App\Services\PosCheckoutService;

class POSOrderController extends Controller
{
    public function __construct(private readonly PosCheckoutService $checkoutService)
    {
    }

    public function store(Request $request)
    {
        $payload = $request->validate([
            'restaurant_id' => 'required|integer',
            'cashier_id' => 'required|integer',
            'pos_shift_id' => 'nullable|integer',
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

        $order = $this->checkoutService->checkout($payload);

        return response()->json(['success' => true, 'data' => $order]);
    }
}

