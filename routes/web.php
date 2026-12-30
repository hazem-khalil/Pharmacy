<?php

use App\Http\Controllers\BatchController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ScannerController;
use App\Http\Controllers\StockMovementController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Switch the interface language between English and Arabic.
Route::get('lang/{locale}', function (string $locale) {
    session(['locale' => $locale]);

    return back();
})->whereIn('locale', ['en', 'ar'])->name('lang.switch');

Route::resource('medicines', MedicineController::class);
Route::resource('batches', BatchController::class)->except('show');

// Stock movements: incoming (receive) and outgoing (sell).
Route::get('movements', [StockMovementController::class, 'index'])->name('movements.index');
Route::get('movements/sell', [StockMovementController::class, 'createSell'])->name('movements.sell');
Route::post('movements/sell', [StockMovementController::class, 'storeSell'])->name('movements.sell.store');
Route::get('movements/receive', [StockMovementController::class, 'createReceive'])->name('movements.receive');
Route::post('movements/receive', [StockMovementController::class, 'storeReceive'])->name('movements.receive.store');

// Camera scanner: identify a medicine and adjust its stock.
Route::get('scan', [ScannerController::class, 'index'])->name('scan');
Route::post('scan/lookup', [ScannerController::class, 'lookup'])->name('scan.lookup');
Route::post('scan/sell', [ScannerController::class, 'sell'])->name('scan.sell');
Route::post('scan/receive', [ScannerController::class, 'receive'])->name('scan.receive');
