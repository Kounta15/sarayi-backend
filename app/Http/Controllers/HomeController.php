<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\Stock; // si tu n'as pas ce modèle, supprime la partie lowStock plus bas
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $startOfToday = now()->startOfDay();
        $endOfToday   = now()->endOfDay();

        $stats = [
            'products'     => Product::where('actif', true)->count(),
            'categories'   => Category::count(),
            'ordersToday'  => Order::whereBetween('created_at', [$startOfToday, $endOfToday])->count(),
            'revenueToday' => (float) Order::whereBetween('created_at', [$startOfToday, $endOfToday])->sum('total_ttc'),
        ];

        // Ventes 7 jours
        $start7 = now()->subDays(6)->startOfDay();
        $salesRows = Order::selectRaw("DATE(created_at) as day, SUM(total_ttc) as total")
            ->where('created_at', '>=', $start7)
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        $labels = [];
        $series = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = now()->subDays($i)->startOfDay()->toDateString();
            $labels[] = Carbon::parse($d)->isoFormat('DD MMM');
            $row = $salesRows->firstWhere('day', $d);
            $series[] = $row ? (float)$row->total : 0.0;
        }

        // Donut statuts
        $ordersByStatus = Order::select('statut', DB::raw('COUNT(*) as count'))
            ->groupBy('statut')
            ->pluck('count', 'statut');

        // Stocks bas (optionnel)
        $lowStock = class_exists(Stock::class)
            ? Stock::with('product:id,libelle')
                ->whereColumn('quantite', '<=', 'seuil_alerte')
                ->orderBy('quantite')
                ->take(10)
                ->get(['id','product_id','quantite','seuil_alerte'])
            : collect();

        // Dernières commandes
        $recentOrders = Order::latest('created_at')
            ->take(10)
            ->get(['id','code','client_nom','total_ttc','statut','created_at']);

        return view('dashboard.index', [
            'stats'          => $stats,
            'chart7Labels'   => $labels,
            'chart7Series'   => $series,
            'ordersByStatus' => $ordersByStatus,
            'lowStock'       => $lowStock,
            'recentOrders'   => $recentOrders,
        ]);
    }
}
