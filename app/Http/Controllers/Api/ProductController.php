<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Http\Resources\ProductResource;

class ProductController extends Controller
{
    public function index()
    {
        // Liste paginée de produits pour le mobile
        return ProductResource::collection(
            Product::orderBy('id', 'asc')->paginate(12)
        );
    }
}
