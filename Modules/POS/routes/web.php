<?php

use Illuminate\Support\Facades\Route;
use Modules\POS\App\Http\Controllers\POSDashboardController;
use Modules\POS\App\Http\Controllers\POSShiftController;
use Modules\POS\App\Http\Controllers\POSOrderController;
use Modules\POS\App\Http\Controllers\POSRefundController;
use Modules\POS\App\Http\Controllers\POSReportController;

/*
|--------------------------------------------------------------------------
| POS Web Routes (Restaurant Panel)
|--------------------------------------------------------------------------
*/

Route::group([
    'as' => 'pos.',
    'prefix' => 'restaurant/pos',
    'middleware' => ['restaurant', 'HtmlSpecialchars'],
], function () {
    Route::get('/', [POSDashboardController::class, 'index'])->name('dashboard');

    // Shift management
    Route::get('/shift', [POSShiftController::class, 'index'])->name('shift.index');
    Route::post('/shift/open', [POSShiftController::class, 'open'])->name('shift.open');
    Route::post('/shift/close', [POSShiftController::class, 'close'])->name('shift.close');
    Route::delete('/shift/{shift}', [POSShiftController::class, 'destroy'])->name('shift.destroy');

    // Sales
    Route::get('/sale', [POSOrderController::class, 'create'])->name('sale.create');
    Route::get('/products/search', [POSOrderController::class, 'searchProducts'])->name('products.search');
    Route::post('/orders', [POSOrderController::class, 'store'])->name('orders.store');
    Route::get('/orders', [POSOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [POSOrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/receipt', [POSOrderController::class, 'receipt'])->name('orders.receipt');
    Route::post('/orders/{order}/collect-due', [POSOrderController::class, 'collectDue'])->name('orders.collect_due');

    // Refunds
    Route::get('/refund', [POSRefundController::class, 'index'])->name('refund.index');
    Route::post('/orders/{order}/refund', [POSRefundController::class, 'store'])->name('refund.store');

    // Reports
    Route::get('/reports', [POSReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/shift', [POSReportController::class, 'shift'])->name('reports.shift');
    Route::get('/reports/daily', [POSReportController::class, 'daily'])->name('reports.daily');
    Route::get('/reports/cashiers', [POSReportController::class, 'cashiers'])->name('reports.cashiers');
    Route::delete('/reports/cashiers/{name}', [POSReportController::class, 'destroyCashier'])->name('reports.cashiers.destroy');
    Route::get('/reports/payments', [POSReportController::class, 'payments'])->name('reports.payments');
    Route::get('/reports/purchase-history', [POSReportController::class, 'purchaseHistory'])->name('reports.purchase_history');
    Route::get('/reports/due-customers', [POSReportController::class, 'dueCustomers'])->name('reports.due_customers');
    Route::get('/reports/refunds', [POSReportController::class, 'refunds'])->name('reports.refunds');
});
