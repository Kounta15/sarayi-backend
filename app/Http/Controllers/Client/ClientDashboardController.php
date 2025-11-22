<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $orders = Order::where('client_id', $user->id)
            ->latest()->take(6)->get();

        // Statut des commandes (compte par statut)
        $byStatus = Order::where('client_id', $user->id)
            ->selectRaw('statut, count(*) as c')
            ->groupBy('statut')->get();

        // Suggestions simples : produits actifs triés par récence
        $suggestions = Product::where('actif', true)
            ->latest()->take(6)->get();

        return view('client.dashboard', compact('orders','byStatus','suggestions'));
    }
}
