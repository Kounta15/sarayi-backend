<?php

// app/Http/Controllers/CartController.php
namespace App\Http\Controllers;

use App\Models\Product;
use App\Support\Cart;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function show() {
        $t = Cart::totals();
        return view('cart.show', $t);
    }

    public function add(Request $r) {
        $data = $r->validate([
            'product_id' => 'required|uuid|exists:products,id',
            'qty'        => 'nullable|integer|min:1',
        ]);
        $p = Product::findOrFail($data['product_id']);
        Cart::add($p, $data['qty'] ?? 1);
        return response()->json(['ok'=>true, 'cart'=>Cart::totals()]);
    }

    public function update(Request $r) {
        $data = $r->validate([
            'key' => 'required|string',
            'qty' => 'required|integer|min:1',
        ]);
        Cart::update($data['key'], $data['qty']);
        return back();
    }

    public function remove(Request $r) {
        Cart::remove($r->string('key'));
        return back();
    }
}
