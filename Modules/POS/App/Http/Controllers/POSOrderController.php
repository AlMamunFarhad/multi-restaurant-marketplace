<?php

namespace Modules\POS\App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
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
        $products = $this->productSearch->search($restaurant->id, $q, 15);

        return view('pos::sale.create', compact('openShift', 'terminals', 'products', 'q'));
    }

    public function index(Request $request)
    {
        $restaurant = $this->restaurant();

        $from = $request->query('from', now()->subDays(7)->toDateString());
        $to = $request->query('to', now()->toDateString());
        $q = trim((string) $request->query('q', ''));

        $ordersQuery = Order::query()
            ->where('restaurant_id', $restaurant->id)
            ->where('sales_channel', 'pos')
            ->whereBetween(\DB::raw('DATE(created_at)'), [$from, $to])
            ->latest('id');

        if ($q !== '') {
            $ordersQuery->where(function ($builder) use ($q) {
                $builder->where('id', $q)
                    ->orWhere('receipt_number', 'like', "%{$q}%");
            });
        }

        $orders = $ordersQuery->paginate(25)->withQueryString();

        if ($request->ajax()) {
            return response()->json([
                'table' => view('pos::orders.partials.table', compact('orders'))->render(),
                'pagination' => $orders->links('pagination::bootstrap-5')->render(),
            ]);
        }

        return view('pos::orders.index', compact('orders', 'from', 'to', 'q'));
    }

    public function searchProducts(Request $request): JsonResponse
    {
        $restaurant = $this->restaurant();

        $q = $request->query('q');
        $limit = (int) ($request->query('limit') ?? 15);
        $page = (int) ($request->query('page') ?? 1);

        $products = $this->productSearch->search($restaurant->id, $q, $limit, $page);
        $generalSetting = Cache::get('setting');
        $placeholder = $generalSetting?->placeholder_image ?: null;

        return response()->json([
            'data' => $products->map(function ($p) use ($placeholder) {
                $imagePath = $p->image ?: $placeholder;

                return [
                    'id' => (int) $p->id,
                    'name' => (string) $p->name,
                    'price' => (float) $p->price,
                    'image_url' => $imagePath ? asset($imagePath) : null,
                ];
            })->values(),
        ]);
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
            'totals.paid_amount' => 'nullable|numeric|min:0',
            'totals.due_amount' => 'nullable|numeric|min:0',
            'pos_customer_name' => 'nullable|string|max:255',
            'pos_customer_phone' => 'nullable|string|max:50',
            'pos_customer_address' => 'nullable|string|max:1000',
        ]);

        $paymentsSum = (float) array_sum(array_column($payload['payments'], 'amount'));
        if ($paymentsSum > (float) $payload['totals']['grand_total']) {
            return back()->with(['message' => 'Total paid amount cannot exceed Grand Total', 'alert-type' => 'error']);
        }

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
            'pos_customer_name' => $payload['pos_customer_name'] ?? null,
            'pos_customer_phone' => $payload['pos_customer_phone'] ?? null,
            'pos_customer_address' => $payload['pos_customer_address'] ?? null,
        ]);

        return redirect()->route('pos.orders.receipt', $order->id)->with(['message' => 'Sale completed', 'alert-type' => 'success']);
    }

    public function show(Order $order)
    {
        $restaurant = $this->restaurant();
        abort_unless((int) $order->restaurant_id === (int) $restaurant->id, 404);

        $order->load(['items.product']);

        $payment = \Modules\POS\App\Models\PosPayment::where('order_id', $order->id)->first();
        $tenderType = $payment ? $payment->tender_type : 'cash';

        return view('pos::orders.show', compact('order', 'tenderType'));
    }

    public function receipt(Order $order)
    {
        $restaurant = $this->restaurant();
        abort_unless((int) $order->restaurant_id === (int) $restaurant->id, 404);

        $order->load(['items.product', 'posShift']);
        $payments = \Modules\POS\App\Models\PosPayment::where('order_id', $order->id)->get();

        return view('pos::receipt.thermal', compact('order', 'restaurant', 'payments'));
    }

    public function collectDue(Request $request, Order $order): RedirectResponse
    {
        $restaurant = $this->restaurant();
        abort_unless((int) $order->restaurant_id === (int) $restaurant->id, 404);

        if ((float) $order->due_amount <= 0) {
            return back()->with(['message' => 'This order has no outstanding due amount', 'alert-type' => 'error']);
        }

        $cashierId = $this->cashierId();
        $openShift = $this->shiftRepository->getOpenShiftForCashier($restaurant->id, $cashierId);
        if (!$openShift) {
            return back()->with(['message' => 'Open a shift first to collect due payment', 'alert-type' => 'error']);
        }

        $payload = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'tender_type' => 'required|string|max:50',
            'reference' => 'nullable|string|max:255',
        ]);

        $collectAmount = (float) $payload['amount'];
        if ($collectAmount > (float) $order->due_amount) {
            return back()->with(['message' => 'Collection amount cannot exceed outstanding due amount', 'alert-type' => 'error']);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($order, $restaurant, $cashierId, $openShift, $payload, $collectAmount) {
            // 1. Create new payment transaction
            \Modules\POS\App\Models\PosPayment::query()->create([
                'order_id' => $order->id,
                'restaurant_id' => $restaurant->id,
                'pos_shift_id' => $openShift->id,
                'pos_terminal_id' => $order->pos_terminal_id,
                'cashier_id' => $cashierId,
                'tender_type' => $payload['tender_type'],
                'amount' => $collectAmount,
                'reference' => $payload['reference'] ?? null,
                'status' => 'captured',
            ]);

            // 2. Adjust paid & due amounts on order
            $newPaid = (float) $order->paid_amount + $collectAmount;
            $newDue = (float) $order->due_amount - $collectAmount;

            $order->paid_amount = $newPaid;
            $order->due_amount = $newDue;

            if ($newDue <= 0) {
                $order->payment_status = 'success';
            } else {
                $order->payment_status = 'partial';
            }

            $order->paid_at = now();
            $order->save();

            // 3. Recalculate shift expected cash via listener
            event(new \Modules\POS\App\Events\PosOrderCompleted($order->id));
        });

        return redirect()->route('pos.orders.show', $order->id)->with(['message' => 'Due payment collected successfully', 'alert-type' => 'success']);
    }
}
