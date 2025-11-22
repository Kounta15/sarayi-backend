<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    // POST /v1/orders/{order}/pay (CLIENT)
    public function pay(Request $request, Order $order)
    {
        // Optionnel : vérifier propriétaire : $request->user()->id == $order->client_id

        $data = $request->validate([
            'mode'   => ['required', Rule::in(['EN_LIGNE','A_LA_LIVRAISON'])],
            'montant'=> ['required','numeric','min:0.01'],
            'ref'    => ['nullable','string','max:120'],
            'statut' => ['nullable', Rule::in(['EN_ATTENTE','ACCEPTE','REFUSE'])], // si tu veux forcer
        ]);

        $payment = Payment::create([
            'order_id'    => $order->id,
            'mode'        => $data['mode'],
            'statut'      => $data['statut'] ?? 'ACCEPTE', // simplifié
            'montant'     => $data['montant'],
            'ref_externe' => $data['ref'] ?? null,
            'date'        => now(),
        ]);

        // TODO: si accepté, marquer la commande VALIDE selon ton workflow.

        return response()->json([
            'message' => 'Paiement enregistré',
            'payment' => $payment
        ], 201);
    }
}
