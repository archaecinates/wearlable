<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;

// Bisa dibuka tanpa login
Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// Wajib login + dibatasi waktu
Route::middleware(['auth', 'session.timeout'])->group(function () {

    Route::get('/dashboard', function () {
        $products = DB::table('products')->get();

        return view('dashboard', compact('products'));
    });

    Route::get('/cart', function () {
        return view('cart');
    });

    Route::get('/checkout', [CheckoutController::class, 'index']);

    Route::get('/history', function () {
        return view('history');
    });

    Route::post('/logout', [AuthController::class, 'logout']);
});