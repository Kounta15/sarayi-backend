<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\ProductResource;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $perPage = min((int) $request->get('per_page', 12), 100);

        $query = Product::query()
            ->where('actif', true)
           ->with(['category']) // 👈 OBLIGATOIRE
            ->orderBy('created_at','desc');

        return ProductResource::collection($query->paginate($perPage));
    }

    public function show(Product $product)
    {
        $product->load(['category','stock']); // 👈 OBLIGATOIRE
        return new ProductResource($product);
    }
}
