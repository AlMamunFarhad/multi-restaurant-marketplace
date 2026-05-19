<?php

namespace Modules\POS\App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Order\App\Models\Order;
use Modules\Order\App\Models\OrderItem;
use Modules\POS\App\Models\PosPayment;
use Modules\POS\App\Models\PosShift;

class POSReportController extends POSBaseController
{
    public function index()
    {
        return view('pos::reports.index');
    }

    public function shift(Request $request)
    {
        $restaurant = $this->restaurant();

        $shifts = PosShift::query()
            ->with(['cashier'])
            ->select([
                'pos_shifts.*',
                DB::raw('(SELECT COUNT(*) FROM orders WHERE orders.pos_shift_id = pos_shifts.id) as orders_count'),
                DB::raw('(SELECT COALESCE(SUM(grand_total), 0) FROM orders WHERE orders.pos_shift_id = pos_shifts.id) as total_sold'),
            ])
            ->where('restaurant_id', $restaurant->id)
            ->latest('opened_at')
            ->limit(50)
            ->get();

        return view('pos::reports.shift', compact('shifts'));
    }

    public function daily(Request $request)
    {
        $restaurant = $this->restaurant();
        $from = $request->query('from', now()->subDays(7)->toDateString());
        $to = $request->query('to', now()->toDateString());

        $rows = Order::query()
            ->select([
                DB::raw('DATE(created_at) as d'),
                DB::raw('COUNT(*) as orders_count'),
                DB::raw('SUM(grand_total) as gross_sales'),
            ])
            ->where('restaurant_id', $restaurant->id)
            ->where('sales_channel', 'pos')
            ->whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('d', 'desc')
            ->get();

        return view('pos::reports.daily', compact('rows', 'from', 'to'));
    }

    public function cashiers(Request $request)
    {
        $restaurant = $this->restaurant();

        $rows = Order::query()
            ->leftJoin('pos_shifts', 'orders.pos_shift_id', '=', 'pos_shifts.id')
            ->select([
                DB::raw("COALESCE(pos_shifts.user_name, 'Restaurant Admin') as cashier_name"),
                DB::raw('COUNT(orders.id) as orders_count'),
                DB::raw('SUM(orders.grand_total) as gross_sales'),
            ])
            ->where('orders.restaurant_id', $restaurant->id)
            ->where('orders.sales_channel', 'pos')
            ->groupBy('pos_shifts.user_name')
            ->orderByDesc('gross_sales')
            ->limit(50)
            ->get();

        return view('pos::reports.cashiers', compact('rows'));
    }

    public function payments(Request $request)
    {
        $restaurant = $this->restaurant();
        $from = $request->query('from', now()->subDays(7)->toDateString());
        $to = $request->query('to', now()->toDateString());

        $rows = PosPayment::query()
            ->select([
                'tender_type',
                DB::raw('COUNT(*) as payments_count'),
                DB::raw('SUM(amount) as total_amount'),
            ])
            ->where('restaurant_id', $restaurant->id)
            ->whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->where('status', 'captured')
            ->groupBy('tender_type')
            ->orderByDesc('total_amount')
            ->get();

        return view('pos::reports.payments', compact('rows', 'from', 'to'));
    }

    public function purchaseHistory(Request $request)
    {
        $restaurant = $this->restaurant();
        $cashierId = $this->cashierId();
        $from = $request->query('from', now()->subDays(30)->toDateString());
        $to = $request->query('to', now()->toDateString());

        $orders = Order::query()
            ->where('restaurant_id', $restaurant->id)
            ->where('sales_channel', 'pos')
            ->whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->with(['items.product'])
            ->latest('id')
            ->limit(200)
            ->get();

        $orderIds = $orders->pluck('id')->all();

        $totalDueAmount = (float) $orders->sum('grand_total');

        $totalPaidAmount = (float) PosPayment::query()
            ->where('restaurant_id', $restaurant->id)
            ->where('status', 'captured')
            ->whereBetween(DB::raw('DATE(created_at)'), [$from, $to])
            ->sum('amount');

        $totalProductsBought = 0;
        if (count($orderIds) > 0) {
            $totalProductsBought = (int) OrderItem::query()->whereIn('order_id', $orderIds)->sum('qty');
        }

        $purchasedProducts = [];
        foreach ($orders as $order) {
            foreach ($order->items as $item) {
                $pid = (int) $item->product_id;
                if (!isset($purchasedProducts[$pid])) {
                    $purchasedProducts[$pid] = [
                        'product_id' => $pid,
                        'name' => $item->product?->name ?? ('#' . $pid),
                        'qty' => 0,
                        'total' => 0.0,
                        'orders' => [],
                    ];
                }

                $purchasedProducts[$pid]['qty'] += (int) $item->qty;
                $purchasedProducts[$pid]['total'] += (float) $item->total;
                $purchasedProducts[$pid]['orders'][$order->id] = true;
            }
        }

        $purchasedProducts = collect($purchasedProducts)
            ->map(function ($row) {
                $ordersCount = is_array($row['orders']) ? count($row['orders']) : 0;
                unset($row['orders']);
                $row['orders_count'] = $ordersCount;
                $row['avg_price'] = $row['qty'] > 0 ? ($row['total'] / $row['qty']) : 0.0;
                return $row;
            })
            ->sortByDesc('qty')
            ->values();

        return view('pos::reports.purchase_history', compact(
            'from',
            'to',
            'orders',
            'totalDueAmount',
            'totalPaidAmount',
            'totalProductsBought',
            'purchasedProducts'
        ));
    }

    public function dueCustomers(Request $request)
    {
        $restaurant = $this->restaurant();
        
        $from = $request->query('from');
        $to = $request->query('to');
        $q = $request->query('q');

        $query = Order::query()
            ->where('restaurant_id', $restaurant->id)
            ->where('sales_channel', 'pos')
            ->where('due_amount', '>', 0)
            ->with(['items', 'deliveryman', 'restaurant', 'posShift']);

        if ($from && $to) {
            $query->whereBetween(DB::raw('DATE(created_at)'), [$from, $to]);
        }

        if ($q) {
            $cleanQ = ltrim($q, '#');
            $query->where(function ($qb) use ($q, $cleanQ) {
                $qb->where('id', $cleanQ)
                   ->orWhere('pos_customer_name', 'like', "%{$q}%")
                   ->orWhere('pos_customer_phone', 'like', "%{$q}%")
                   ->orWhere('receipt_number', 'like', "%{$q}%");
            });
        }

        $dueOrders = $query->latest('id')->paginate(20)->withQueryString();

        return view('pos::reports.due_customers', compact('dueOrders', 'from', 'to', 'q'));
    }

    public function refunds(Request $request)
    {
        $restaurant = $this->restaurant();
        $from = $request->query('from', now()->subDays(30)->toDateString());
        $to = $request->query('to', now()->toDateString());

        $refunds = \Modules\POS\App\Models\PosRefund::query()
            ->where('restaurant_id', $restaurant->id)
            ->whereBetween(DB::raw('DATE(processed_at)'), [$from, $to])
            ->with(['order', 'cashier', 'posShift'])
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('pos::reports.refunds', compact('refunds', 'from', 'to'));
    }

    public function destroyCashier($name): \Illuminate\Http\RedirectResponse
    {
        $restaurant = $this->restaurant();

        // 1. Get all shifts belonging to this restaurant and cashier name
        $shifts = \Modules\POS\App\Models\PosShift::where('restaurant_id', $restaurant->id)
            ->where('user_name', $name)
            ->get();

        foreach ($shifts as $shift) {
            if ($shift->status === 'open') {
                return back()->with(['message' => 'Cannot delete an active open shift for ' . $name, 'alert-type' => 'error']);
            }
            // Dissociate references safely
            \Modules\Order\App\Models\Order::where('pos_shift_id', $shift->id)->update(['pos_shift_id' => null]);
            \Modules\POS\App\Models\PosPayment::where('pos_shift_id', $shift->id)->update(['pos_shift_id' => null]);
            \Modules\POS\App\Models\PosRefund::where('pos_shift_id', $shift->id)->update(['pos_shift_id' => null]);
            $shift->delete();
        }

        return back()->with(['message' => 'Cashier performance records cleared successfully', 'alert-type' => 'success']);
    }
}
