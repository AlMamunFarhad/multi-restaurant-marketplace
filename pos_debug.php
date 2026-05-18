<?php

require __DIR__ . '/vendor/autoload.php';

$app = require __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$restaurant = Modules\Restaurant\Entities\Restaurant::query()->first();
echo "restaurant_id=" . ($restaurant?->id ?? 'null') . PHP_EOL;

if (!$restaurant) {
    exit(0);
}

$totalProducts = Modules\Product\App\Models\Product::query()
    ->where('restaurant_id', $restaurant->id)
    ->count();

$enabledProducts = Modules\Product\App\Models\Product::query()
    ->where('restaurant_id', $restaurant->id)
    ->where('status', 'enable')
    ->count();

$anyStatuses = Modules\Product\App\Models\Product::query()
    ->select('status', Illuminate\Support\Facades\DB::raw('COUNT(*) as c'))
    ->where('restaurant_id', $restaurant->id)
    ->groupBy('status')
    ->orderByDesc('c')
    ->get()
    ->toArray();

echo "products_total={$totalProducts}" . PHP_EOL;
echo "products_status_enable={$enabledProducts}" . PHP_EOL;
echo "status_breakdown=" . json_encode($anyStatuses) . PHP_EOL;

$overall = Illuminate\Support\Facades\DB::table('products')->count();
$overallByRestaurant = Illuminate\Support\Facades\DB::table('products')
    ->select('restaurant_id', Illuminate\Support\Facades\DB::raw('COUNT(*) as c'))
    ->groupBy('restaurant_id')
    ->orderByDesc('c')
    ->limit(10)
    ->get();
echo "overall_products={$overall}" . PHP_EOL;
echo "top_restaurants=" . $overallByRestaurant->toJson() . PHP_EOL;
