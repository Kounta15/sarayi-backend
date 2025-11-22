@extends('layouts.app')

@section('content')
<div class="max-w-xl mx-auto p-6 bg-white border rounded">
  <h1 class="text-xl font-semibold mb-4">Paiement {{ $payment->provider }}</h1>

  <p class="mb-2">Commande : <b>{{ $payment->order->code }}</b></p>
  <p class="mb-6">Montant : <b>{{ number_format($payment->amount ?? $payment->montant,0,',',' ') }} {{ $payment->order->currency }}</b></p>

  <div class="flex gap-2">
    <a href="{{ route('payments.sim.success',$payment) }}"
       class="px-4 py-2 rounded bg-green-600 text-white">Simuler SUCCÈS</a>
    <a href="{{ route('payments.sim.fail',$payment) }}"
       class="px-4 py-2 rounded bg-red-600 text-white">Simuler ÉCHEC</a>
    <a href="{{ route('orders.track', $payment->order->code) }}"
       class="ms-auto px-4 py-2 rounded border">Retour suivi</a>
  </div>

  <p class="text-xs text-gray-500 mt-6">
    Sandbox : on simulera ensuite un vrai retour **Wave/OM** par webhook.
  </p>
</div>
@endsection
