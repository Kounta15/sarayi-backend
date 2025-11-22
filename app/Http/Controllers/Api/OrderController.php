<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;

class OrderController extends Controller
{
    // GET /api/v1/orders
    public function index(Request $request)
    {
        $user = $request->user();

        $orders = Order::with(['items.product'])
            ->where('user_id', $user->id)
            ->latest()
            ->get()
            ->map(function ($o) {
                return [
                    'id'           => $o->id,
                    'total'        => $o->total_amount ?? $o->total ?? 0,
                    'status'       => $o->status ?? 'en cours',
                    'payment_mode' => $o->payment_mode ?? 'cash',
                    'created_at'   => $o->created_at?->toIso8601String(),
                    'items'        => $o->items->map(function ($it) {
                        return [
                            'product'  => [
                                'id'    => $it->product?->id,
                                'name'  => $it->product?->name ?? $it->product?->libelle,
                                'price' => $it->product?->price ?? $it->product?->prix ?? 0,
                            ],
                            'quantity' => $it->quantity,
                        ];
                    })->values(),
                ];
            });

        return response()->json($orders, 200);
    }
}
