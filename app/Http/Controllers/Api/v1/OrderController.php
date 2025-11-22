<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    // GET /api/v1/orders (ADMIN)
    public function index(Request $request)
    {
        $rows = Order::with(['user', 'items.product', 'payment'])
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return response()->json($rows);
    }

    // GET /api/v1/orders/mine (CLIENT ou LIVREUR selon logique)
    public function mine(Request $request)
    {
        $user = $request->user();

        $rows = Order::with(['items.product', 'payment'])
            ->where('user_id', $user->id)
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return response()->json($rows);
    }

    // POST /api/v1/orders/place (CLIENT – utilisé par le mobile)
   // app/Http/Controllers/Api/V1/OrderController.php

public function place(Request $request)
{
    $data = $request->validate([
        'items'              => ['required','array','min:1'],
        'items.*.product_id' => ['required','string','exists:products,id'],
        'items.*.quantity'   => ['required','integer','min:1'],
        'items.*.unit_price' => ['required','numeric','min:0'],

        'delivery_address'   => ['required','string','max:255'],
        'delivery_phone'     => ['required','string','max:50'],
        'delivery_mode'      => ['required', Rule::in(['sur_place','emporter','livraison'])],
        'payment_mode'       => ['required', Rule::in(['cash','om','wave'])],
        'notes'              => ['nullable','string'],
    ]);

    $user = $request->user();

    return DB::transaction(function () use ($data, $user) {
        $subtotal = 0;

        // code court type CMD-251122211729
        $code = 'CMD-'.now()->format('ymdHis');

        $order = Order::forceCreate([
            'code'            => $code,
            'user_id'         => $user->id,
            'name'            => $user->name ?? $user->email,
            'email'           => $user->email,
            'phone'           => $data['delivery_phone'],
            'address_line'    => $data['delivery_address'],
            'city'            => 'Dakar',
            'notes'           => $data['notes'] ?? null,

            'currency'        => 'XOF',
            'subtotal'        => 0,
            'tax'             => 0,
            'discount'        => 0,
            'total'           => 0,

            'status'          => Order::S_PENDING,
            'payment_method'  => match ($data['payment_mode']) {
                'cash' => 'COD',
                'om'   => 'OM',
                'wave' => 'WAVE',
                default => 'COD',
            },
            'payment_status'  => Order::PS_UNPAID,
        ]);

        foreach ($data['items'] as $it) {
            $product = Product::findOrFail($it['product_id']);

            $qty = (int) $it['quantity'];

            // 🔥 priorité : prix envoyé par le mobile (unit_price),
            // sinon prix du produit en BDD
            $price = $it['unit_price']
                ?? $product->price
                ?? $product->prix
                ?? 0;

            $price = (int) round($price);
            $lineTotal = $price * $qty;
            $subtotal += $lineTotal;

            OrderItem::create([
                'order_id'   => $order->id,
                'product_id' => $product->id,
                'name'       => $product->name ?? $product->libelle ?? 'Produit',
                // ⬇️ bien mettre les colonnes qui existent dans ta table
                'price'      => $price,
                'quantity'   => $qty,
                'total'      => $lineTotal,
                'image'      => $product->image
                                ?? $product->image_path
                                ?? $product->image_url
                                ?? null,
            ]);
        }

        $order->update([
            'subtotal' => $subtotal,
            'total'    => $subtotal,
        ]);

        return response()->json([
            'message' => 'Commande créée',
            'order'   => $order->load('items.product'),
        ], 201);
    });
}


    // GET /api/v1/orders/{order}
    public function show(Request $request, Order $order)
    {
        return response()->json(
            $order->load(['user', 'items.product', 'payment'])
        );
    }

    // PATCH or POST (delivery) /api/v1/.../orders/{order}/status
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([
                Order::S_PENDING,
                Order::S_CONFIRMED,
                Order::S_PREP,
                Order::S_READY,
                Order::S_ASSIGNED,
                Order::S_DELIVERED,
                Order::S_CANCELLED,
            ])],
        ]);

        $order->update(['status' => $data['status']]);

        return response()->json([
            'message' => 'Statut mis à jour',
            'order'   => $order,
        ]);
    }

    // POST /api/v1/orders/{order}/cancel
    public function cancel(Request $request, Order $order)
    {
        $user = $request->user();

        // Optionnel : sécurité basique
        if (method_exists($user, 'hasRole') && !$user->hasRole('ADMIN') && $order->user_id !== $user->id) {
            return response()->json(['message' => 'Action non autorisée'], 403);
        }

        if (!in_array($order->status, [Order::S_PENDING, Order::S_CONFIRMED], true)) {
            return response()->json([
                'message' => 'Cette commande ne peut plus être annulée.',
            ], 422);
        }

        $order->update(['status' => Order::S_CANCELLED]);

        return response()->json([
            'message' => 'Commande annulée avec succès.',
            'order'   => $order,
        ]);
    }

    // Ancienne méthode non utilisée
    public function store(Request $request)
    {
        abort(404, 'Not implemented');
    }
}
