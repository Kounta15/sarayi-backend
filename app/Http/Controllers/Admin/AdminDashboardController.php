<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use App\Models\Stock;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $kpi = [
            'orders'      => Order::count(),
            'revenue'     => Order::sum('total_ttc'),
            'products'    => Product::where('actif', true)->count(),
            'lowStocks'   => Stock::whereColumn('quantite','<=','seuil_alerte')->count(),
        ];

        // Ventes 14 derniers jours
        $sales = Order::selectRaw("to_char(created_at, 'DD Mon') as d, sum(total_ttc)::float as total")
            ->where('created_at', '>=', now()->subDays(13)->startOfDay())
            ->groupBy('d')
            ->orderByRaw("min(created_at)")
            ->get();

        // Répartition par catégorie (montant)
        $byCat = Category::query()
            ->leftJoin('products','products.category_id','=','categories.id')
            ->leftJoin('order_items','order_items.product_id','=','products.id')
            ->leftJoin('orders','orders.id','=','order_items.order_id')
            ->selectRaw('categories.libelle, coalesce(sum(order_items.quantite*order_items.prix_unitaire),0)::float as total')
            ->groupBy('categories.libelle')
            ->orderByDesc('total')
            ->get();

        $latestOrders = Order::latest()->take(8)->get();

        $lowStockList = Stock::with('product')
            ->whereColumn('quantite','<=','seuil_alerte')
            ->orderBy('quantite')
            ->take(8)->get();

        return view('admin.dashboard', compact('kpi','sales','byCat','latestOrders','lowStockList'));
    }
}
