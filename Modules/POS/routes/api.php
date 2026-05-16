<?php

use Illuminate\Support\Facades\Route;
use Modules\POS\App\Http\Controllers\Api\POSProductController;
use Modules\POS\App\Http\Controllers\Api\POSOrderController as ApiPOSOrderController;
use Modules\POS\App\Http\Controllers\Api\POSRefundController as ApiPOSRefundController;
use Modules\POS\App\Http\Controllers\Api\POSShiftController as ApiPOSShiftController;

/*
|--------------------------------------------------------------------------
| POS API Routes
|--------------------------------------------------------------------------
| Device/SPA usage. Uses the existing "api" middleware group and requires
| a restaurant-authenticated context (Sanctum recommended for APIs).
*/

Route::prefix('pos')->middleware(['auth:sanctum'])->group(function () {
    Route::get('/products/search', [POSProductController::class, 'search'])->name('pos.api.products.search');

    Route::post('/shifts/open', [ApiPOSShiftController::class, 'open'])->name('pos.api.shifts.open');
    Route::post('/shifts/close', [ApiPOSShiftController::class, 'close'])->name('pos.api.shifts.close');

    Route::post('/orders', [ApiPOSOrderController::class, 'store'])->name('pos.api.orders.store');
    Route::post('/orders/{order}/refund', [ApiPOSRefundController::class, 'store'])->name('pos.api.orders.refund');
});

