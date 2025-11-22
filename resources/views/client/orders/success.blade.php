@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4">
  <h1 class="text-2xl font-semibold mb-2">✅ Commande confirmée</h1>
  <p class="mb-4">Merci ! Votre commande <strong>{{ $order->code }}</strong> a été enregistrée.</p>

  <div class="bg-white p-4 rounded-lg border">
    <h2 class="font-semibold mb-2">Détails</h2>
    <ul class="divide-y">
      @foreach($order->items as $it)
        <li class="py-2 flex justify-between">
          <span>{{ $it->name }} × {{ $it->quantity }}</span>
          <span>{{ number_format($it->total,0,',',' ') }} FCFA</span>
        </li>
      @endforeach
    </ul>
    <div class="mt-3 border-t pt-3 flex justify-between font-semibold text-lg">
      <span>Total</span>
      <span>{{ number_format($order->total,0,',',' ') }} FCFA</span>
    </div>
  </div>

  <div class="mt-4 flex gap-2">
    <a href="{{ route('menu') }}" class="btn btn-outline-dark">← Continuer mes achats</a>
    <a href="{{ route('orders.track', $order->code) }}" class="btn btn-dark">Suivre la commande →</a>
  </div>
</div>
@endsection
