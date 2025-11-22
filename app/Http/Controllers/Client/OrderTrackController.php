<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderTrackController extends Controller
{
    // ... (ta méthode show() existe déjà)

    public function index()
    {
        $orders = Order::where('user_id', auth()->id())
            ->orderByDesc('created_at')

             ->paginate(15);

        return view('client.orders.index', compact('orders'));
    }
}
