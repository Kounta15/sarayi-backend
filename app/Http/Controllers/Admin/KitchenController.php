<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;   // 👈 IMPORT ICI
use App\Models\Order;


class KitchenController extends Controller
{
  public function index()
{
    $today = now()->toDateString();

    $orders = Order::query()
        ->leftJoin('users', 'users.id', '=', 'orders.user_id')
        ->select([
            'orders.id',
            'orders.code',
            'orders.total',
            'orders.status',
            'orders.created_at',
            DB::raw("
                COALESCE(NULLIF(users.name,''),
                         CONCAT(COALESCE(users.prenom,''), ' ', COALESCE(users.nom,''))) AS customer_name
            "),
        ])
        ->whereDate('orders.created_at', $today)
        ->orderByRaw("CASE orders.status
                        WHEN 'recue' THEN 1
                        WHEN 'preparee' THEN 2
                        WHEN 'prete' THEN 3
                        ELSE 4 END")
        ->orderBy('orders.created_at','asc')
        ->get();

    return view('admin.kitchen.index', compact('orders'));
}
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:recue,preparee,prete'
        ]);

        $order->status = $validated['status'];

        if ($validated['status'] === 'preparee' && is_null($order->prepared_at)) {
            $order->prepared_at = now();
        }
        if ($validated['status'] === 'prete' && is_null($order->ready_at)) {
            $order->ready_at = now();
        }

        $order->save();

        return response()->json([
            'ok' => true,
            'order' => $order->only(['id','status','prepared_at','ready_at'])
        ]);
    }

    public function assignToggle(Request $request, Order $order)
    {
        // bascule le booléen
        $order->assigned_to_delivery = ! $order->assigned_to_delivery;
        $order->save();

        return response()->json([
            'ok' => true,
            'assigned_to_delivery' => (bool) $order->assigned_to_delivery
        ]);
    }
}
