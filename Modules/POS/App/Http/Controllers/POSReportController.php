<?php

namespace Modules\POS\App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Order\App\Models\Order;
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
            ->select([
                'cashier_id',
                DB::raw('COUNT(*) as orders_count'),
                DB::raw('SUM(grand_total) as gross_sales'),
            ])
            ->where('restaurant_id', $restaurant->id)
            ->where('sales_channel', 'pos')
            ->groupBy('cashier_id')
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
}

