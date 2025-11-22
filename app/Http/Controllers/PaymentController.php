<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // Démarrer l'étape fournisseur (page sandbox)
    public function start(Payment $payment)
    {
        $payment->load('order');
        abort_if(!$payment->order, 404);

        // Si déjà payé, on renvoie vers le suivi
        if ($payment->status === Payment::S_PAID) {
            return redirect()->route('orders.track', $payment->order->code);
        }

        return view('payments.checkout', compact('payment'));
    }

    // Webhook factice : succès
    public function simulateSuccess(Payment $payment)
    {
        $payment->update([
            'status' => Payment::S_PAID,
            'reference' => 'SIM-'.substr($payment->id,0,8),
        ]);

        // Marque la commande payée
        $order = $payment->order;
        if ($order) {
            $order->update(['payment_status' => 'PAID']);
        }

        return redirect()
            ->route('orders.track', $order->code)
            ->with('ok','Paiement confirmé ✅');
    }

    // Webhook factice : échec
    public function simulateFail(Payment $payment)
    {
        $payment->update(['status' => Payment::S_FAILED]);
        $order = $payment->order;

        return redirect()
            ->route('orders.track', $order->code)
            ->with('error','Paiement refusé ❌');
    }
}
