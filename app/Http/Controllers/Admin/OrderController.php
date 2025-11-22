<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $q = Order::query()
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->orderByDesc('created_at');

        return view('admin.orders.index', [
            'orders' => $q->paginate(20)->withQueryString(),
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['items', 'payment']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => 'required|string',
            'payment_status' => 'nullable|string',
        ]);

        // Mettre à jour statut commande
        $order->update(['status' => $data['status']]);

        // Optionnel : statut paiement
        if (!empty($data['payment_status'])) {
            $order->update(['payment_status' => $data['payment_status']]);

            if ($data['payment_status'] === Order::PS_PAID) {
                $order->markPaid();
            }
        }

        return back()->with('ok', 'Commande mise à jour.');
    }
}
