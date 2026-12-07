
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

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

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout']);

