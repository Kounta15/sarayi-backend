<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DeliveryController extends Controller
{
    // POST /v1/orders/{order}/assign-delivery (ADMIN)
    public function assign(Request $request, Order $order)
    {
        $data = $request->validate([
            'livreur_id' => ['required','uuid','exists:users,id'],
        ]);

        $delivery = Delivery::updateOrCreate(
            ['order_id' => $order->id],
            [
                'livreur_id'  => $data['livreur_id'],
                'statut'      => 'ASSIGNE',
                'date_affect' => now(),
            ]
        );

        return response()->json([
            'message'  => 'Commande assignée au livreur',
            'delivery' => $delivery->load('courier')
        ], 201);
    }

    // PATCH /v1/deliveries/{delivery}/status (ADMIN|LIVREUR)
    public function updateStatus(Request $request, Delivery $delivery)
    {
        $data = $request->validate([
            'statut' => ['required', Rule::in(['ASSIGNE','EN_CHEMIN','LIVREE','ECHEC'])],
            'motif_echec' => ['nullable','string','max:255'],
            'preuve_url'  => ['nullable','string','max:255'],
        ]);

        $delivery->update([
            'statut'       => $data['statut'],
            'motif_echec'  => $data['motif_echec'] ?? $delivery->motif_echec,
            'preuve_url'   => $data['preuve_url']  ?? $delivery->preuve_url,
            'date_depart'  => $data['statut']==='EN_CHEMIN' ? now() : $delivery->date_depart,
            'date_arrivee' => $data['statut']==='LIVREE'    ? now() : $delivery->date_arrivee,
        ]);

        return response()->json([
            'message'  => 'Statut livraison mis à jour',
            'delivery' => $delivery
        ]);
    }
}
