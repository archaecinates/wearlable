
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

Route::get('/checkout', function () {
    return view('checkout');
});

Route::get('/history', function () {
    return view('history');
});
