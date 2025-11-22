<?php

// app/Http/Controllers/OrderController.php
namespace App\Http\Controllers;

use App\Models\Order;

class OrderController extends Controller
{
    public function success(string $id) {
        $order = Order::with('items')->findOrFail($id);
        return view('orders.success', compact('order'));
    }

    public function track(string $code) {
        $order = Order::where('code',$code)->with('items')->firstOrFail();
        return view('orders.track', compact('order'));
    }
    public function index(\Illuminate\Http\Request $request)
{
    $user = $request->user();

    $orders = Order::with(['items.product']) // pas 'client'
        ->where('user_id', $user->id)
        ->latest()
        ->paginate(10);

    // Si tu veux un format simple:
    return response()->json($orders, 200);
}

}

