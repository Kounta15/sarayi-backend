<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    protected function getOpenCart(): Cart
    {
        return Cart::firstOrCreate(
            ['user_id' => auth()->id(), 'status' => 'OPEN'],
            ['currency' => 'XOF', 'total' => 0]
        );
    }

    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|uuid|exists:products,id',
            'qty'        => 'nullable|integer|min:1',
        ]);

        $qty     = max(1, (int)($data['qty'] ?? 1));
        $product = Product::findOrFail($data['product_id']);
        $cart    = $this->getOpenCart();

        // Session cart simple
        $items = session('cart.items', []);
        $key   = $product->id;

        if (isset($items[$key])) {
            $items[$key]['quantity'] += $qty;
        } else {
            $items[$key] = [
                'product_id' => $product->id,
                'name'       => $product->name ?? $product->libelle,
                'price'      => $product->price ?? $product->prix ?? 0,
                'image'      => $product->image_path ?? $product->image_url,
                'quantity'   => $qty,
            ];
        }

        session(['cart.items' => $items]);
            // APRÈS : aller au panier
           return redirect()
           ->route('cart.show')
           ->with('success', 'Produit ajouté au panier.');

    }

    public function show()
    {
         $items = collect(session('cart.items', [])); // ← devient une Collection
         $subtotal = $items->sum(fn($it) => (float)($it['price'] ?? 0) * (int)($it['quantity'] ?? 0));

        return view('client.cart.show', compact('items','subtotal'));

    }
}
