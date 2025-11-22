<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected function getCart(Request $request): array
    {
        return $request->session()->get('cart', []);
    }

    protected function putCart(Request $request, array $cart): void
    {
        $request->session()->put('cart', $cart);
    }

    // GET /v1/cart
    public function show(Request $request)
    {
        $cart = $this->getCart($request);

        // Calcul totaux
        $total = 0;
        foreach ($cart as &$item) {
            $item['total_ligne'] = $item['prix_unitaire'] * $item['quantite'];
            $total += $item['total_ligne'];
        }

        return response()->json([
            'items' => array_values($cart),
            'total' => $total,
        ]);
    }

    // POST /v1/cart/items
    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required','uuid','exists:products,id'],
            'quantite'   => ['required','integer','min:1'],
        ]);

        $product = Product::findOrFail($data['product_id']);

        $cart = $this->getCart($request);
        $key  = $product->id;

        if (isset($cart[$key])) {
            $cart[$key]['quantite'] += $data['quantite'];
        } else {
            $cart[$key] = [
                'product_id'   => $product->id,
                'libelle'      => $product->libelle,
                'prix_unitaire'=> (float) $product->prix,
                'quantite'     => $data['quantite'],
            ];
        }

        $this->putCart($request, $cart);

        return response()->json(['message'=>'Article ajouté','cart'=>$cart]);
    }

    // PATCH /v1/cart/items/{item}
    public function updateQty(Request $request, $item)
    {
        $data = $request->validate([
            'quantite' => ['required','integer','min:1'],
        ]);

        $cart = $this->getCart($request);

        if (!isset($cart[$item])) {
            return response()->json(['message'=>'Article introuvable'], 404);
        }

        $cart[$item]['quantite'] = $data['quantite'];
        $this->putCart($request, $cart);

        return response()->json(['message'=>'Quantité mise à jour','cart'=>$cart]);
    }

    // DELETE /v1/cart/items/{item}
    public function remove(Request $request, $item)
    {
        $cart = $this->getCart($request);
        if (!isset($cart[$item])) {
            return response()->json(['message'=>'Article introuvable'], 404);
        }

        unset($cart[$item]);
        $this->putCart($request, $cart);

        return response()->json(['message'=>'Article supprimé','cart'=>$cart]);
    }
}
