<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
   public function index()
    {
        $cartItems = DB::table('carts_item')
            ->join('products', 'carts_item.product_id', '=', 'products.id')
            ->where('carts_item.cart_id', 1)
            ->select(
                'carts_item.id',
                'products.nama',
                'products.harga',
                'products.image',
                'carts_item.quantity'
            )
            ->get();

        $total = $cartItems->sum(function ($item) {
            return $item->harga * $item->quantity;
        });

        return view('checkout', compact('cartItems', 'total'));
    }
}
