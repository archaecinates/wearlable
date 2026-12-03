<?php

use Illuminate\Support\Facades\Route;

Route::get('/dashboard', function () {
    return view('dashboard');
});

Route::get('/checkout', function () {
    return view('checkout');
});

Route::get('/history', function () {
    return view('history');
});
