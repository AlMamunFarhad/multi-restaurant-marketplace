<?php

namespace Modules\POS\App\Http\Controllers;

use Modules\Order\App\Models\Order;
use Modules\POS\App\Repositories\PosShiftRepository;

class POSDashboardController extends POSBaseController
{
    public function __construct(private readonly PosShiftRepository $shiftRepository)
    {
    }

    public function index()
    {
        $restaurant = $this->restaurant();
        $cashierId = $this->cashierId();

        $openShift = $this->shiftRepository->getOpenShiftForCashier($restaurant->id, $cashierId);

        $todaySales = Order::query()
            ->where('restaurant_id', $restaurant->id)
            ->where('sales_channel', 'pos')
            ->whereDate('created_at', now()->toDateString())
            ->sum('grand_total');

        $todayOrders = Order::query()
            ->where('restaurant_id', $restaurant->id)
            ->where('sales_channel', 'pos')
            ->whereDate('created_at', now()->toDateString())
            ->count();

        $last7Days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $sales = Order::query()
                ->where('restaurant_id', $restaurant->id)
                ->where('sales_channel', 'pos')
                ->whereDate('created_at', $date)
                ->sum('grand_total');
            $orders = Order::query()
                ->where('restaurant_id', $restaurant->id)
                ->where('sales_channel', 'pos')
                ->whereDate('created_at', $date)
                ->count();
            $last7Days->push([
                'date' => now()->subDays($i)->format('M d'),
                'sales' => (float)$sales,
                'orders' => $orders
            ]);
        }
        $chartData = $last7Days;

        return view('pos::dashboard', compact('openShift', 'todaySales', 'todayOrders', 'chartData'));
    }
}

