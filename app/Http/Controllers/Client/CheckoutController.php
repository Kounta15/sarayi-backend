<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;

class CheckoutController extends Controller
{
    public function show()
    {
        $items = collect(session('cart.items', []));
        $subtotal = $items->sum(fn($it) => (float)($it['price'] ?? 0) * (int)($it['quantity'] ?? 0));
        $tax = 0; $discount = 0; // règles simples pour l’instant
        $total = $subtotal + $tax - $discount;

        return view('client.checkout.show', compact('items','subtotal','tax','discount','total'));
    }

   public function place(Request $request)
{
    $data = $request->validate([
        'name'           => 'required|string|max:255',
        'phone'          => 'required|string|max:20',
        'email'          => 'nullable|email',
        'address_line'   => 'required|string|max:255',
        'city'           => 'required|string|max:255',
        'notes'          => 'nullable|string|max:255',
        'payment_method' => 'required|in:COD,CARD',
    ]);

    // Récupérer le panier en session
    $items = collect(session('cart.items', []));
    if ($items->isEmpty()) {
        return redirect()->route('cart.show')->withErrors('Votre panier est vide.');
    }

    $subtotal = $items->sum(fn($it) => (float)($it['price'] ?? 0) * (int)($it['quantity'] ?? 0));
    $tax      = 0;
    $discount = 0;
    $total    = $subtotal + $tax - $discount;

    // 1) Créer la commande
    $order = Order::create([
        'user_id'        => auth()->id(),
        'name'           => $data['name'],
        'email'          => $data['email'] ?? null,
        'phone'          => $data['phone'],
        'address_line'   => $data['address_line'],
        'city'           => $data['city'],
        'notes'          => $data['notes'] ?? null,
        'currency'       => 'XOF',
        'subtotal'       => $subtotal,
        'tax'            => $tax,
        'discount'       => $discount,
        'total'          => $total,
        'status'         => 'PENDING',
        'payment_method' => $data['payment_method'],
        'payment_status' => 'UNPAID',
        'code'           => 'ISI-'.strtoupper(str()->random(6)),
    ]);

    // 2) Enregistrer les lignes de commande
    foreach ($items as $it) {
        OrderItem::create([
            'order_id'   => $order->id,
            'product_id' => $it['product_id'],
            'name'       => $it['name'],
            'price'      => (float)$it['price'],
            'quantity'   => (int)$it['quantity'],
            'total'      => (float)$it['price'] * (int)$it['quantity'],
            'image'      => $it['image'] ?? null,
        ]);

        if ($order->email) {
    \Mail::to($order->email)->queue(new \App\Mail\OrderPlaced($order));
}

    }

    // >>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>>
   // juste après la création de la commande + items
 // juste après la création de la commande + items

$provider = match ($data['payment_method']) {
    'WAVE'   => 'WAVE',
    'OM'     => 'ORANGE',
    'CARD'   => 'GATEWAY',
    default  => 'COD',
};

$payment = Payment::create([
    'order_id' => $order->id,
    'mode'     => $data['payment_method'],   // ex: COD / WAVE / OM
    'provider' => $provider,                 // ex: COD / WAVE / ORANGE
    'amount'   => $total,
    'status'   => Payment::S_INITIATED,
]);

// Vider le panier de la session
session()->forget('cart.items');

if ($provider === 'COD') {
    // Paiement à la livraison → direct tracking
    return redirect()->route('orders.track', $order->code)
                     ->with('ok','Commande passée. Paiement à la livraison.');
}

// Sinon : redirige vers la “passerelle” sandbox
return redirect()
  ->route('orders.track', $order->code)
  ->with('ok', 'Commande passée !');


}


    public function success($id)
    {
        $order = Order::with('items')->findOrFail($id);
        return view('client.orders.success', compact('order'));
    }

    public function track($code)
    {
        $order = Order::with('items')->where('code',$code)->firstOrFail();
        return view('client.orders.track', compact('order'));
    }



}
