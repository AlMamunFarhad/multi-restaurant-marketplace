<?php

use Illuminate\Support\Facades\Route;
use Modules\SmartChatCommerce\App\Http\Controllers\ChatController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::prefix('smart-chat')->middleware(['auth'])->group(function () {
    Route::post('/send', [ChatController::class, 'sendMessage'])->name('smart-chat.send');
    Route::get('/history', [ChatController::class, 'getHistory'])->name('smart-chat.history');
});
