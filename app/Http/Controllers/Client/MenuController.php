<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;

class MenuController extends Controller
{
    public function index()
    {
        $catSlug    = request('cat'); // ?cat=burgers, ?cat=pizzas...
        $categories = Category::orderBy('name')->get(['id','name','slug']);

        $products = Product::active()
            ->when($catSlug, fn($q) =>
                $q->whereHas('category', fn($c) => $c->where('slug', $catSlug))
            )
            ->orderByDesc('created_at')
            ->paginate(12); // pour que ->links() marche

        return view('client.menu', compact('products','categories','catSlug'));
    }
}
