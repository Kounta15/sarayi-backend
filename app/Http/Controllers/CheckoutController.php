<?php

// app/Http/Controllers/CheckoutController.php
namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Support\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function show() {
        $t = Cart::totals();
        abort_if($t['count'] === 0, 302, '', ['Location'=>route('cart.show')]);
        return view('checkout.show', $t);
    }

    public function place(Request $r) {
        $t = Cart::totals();
        if ($t['count'] === 0) return redirect()->route('cart.show');

        $data = $r->validate([
            'customer_name'    => 'required|string|max:120',
            'customer_phone'   => 'required|string|max:30',
            'customer_address' => 'required|string|max:255',
            'delivery_method'  => 'required|in:pickup,delivery',
            'payment_method'   => 'required|in:cash,card',
        ]);

        $order = DB::transaction(function () use ($t, $data) {
            $order = Order::create([
                'id'              => (string) Str::uuid(),
                'code'            => 'ORD-'.now()->format('Ymd-His').'-'.rand(100,999),
                'customer_name'   => $data['customer_name'],
                'customer_phone'  => $data['customer_phone'],
                'customer_address'=> $data['customer_address'],
                'delivery_method' => $data['delivery_method'],
                'payment_method'  => $data['payment_method'],
                'status'          => 'pending',
                'items_count'     => $t['count'],
                'subtotal'        => $t['subtotal'],
                'delivery_fee'    => $t['delivery'],
                'total'           => $t['total'],
            ]);

            foreach ($t['items'] as $k => $it) {
                OrderItem::create([
                    'order_id'    => $order->id,
                    'product_id'  => $it['product_id'],
                    'product_name'=> $it['name'],
                    'unit_price'  => $it['price'],
                    'quantity'    => $it['quantity'],
                    'line_total'  => $it['line_total'],
                    'options'     => $it['options'] ?? null,
                ]);
            }

            return $order;
        });

        Cart::clear();
        return redirect()->route('orders.success', $order->id);
    }
}

