@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4">
  <h1 class="text-2xl font-semibold mb-4">🧾 Paiement</h1>

  @if($items->isEmpty())
    <p>Votre panier est vide.</p>
    <a href="{{ route('menu') }}" class="btn btn-dark">← Retour au menu</a>
  @else
  <div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white p-4 rounded-lg border">
      <h2 class="font-semibold mb-3">Coordonnées</h2>
      <form method="POST" action="{{ route('checkout.place') }}">
        @csrf
        <div class="mb-3">
          <label class="block text-sm">Nom complet</label>
          <input name="name" class="w-full border rounded px-3 py-2" value="{{ old('name', auth()->user()->name ?? '') }}" required>
        </div>
        <div class="mb-3">
          <label class="block text-sm">Téléphone</label>
          <input name="phone" class="w-full border rounded px-3 py-2" value="{{ old('phone') }}" required>
        </div>
        <div class="mb-3">
          <label class="block text-sm">Email </label>
          <input type="email" name="email" class="w-full border rounded px-3 py-2" value="{{ old('email', auth()->user()->email ?? '') }}">
        </div>

        <h2 class="font-semibold mt-4 mb-2">Adresse</h2>
        <div class="mb-3">
          <label class="block text-sm">Adresse</label>
          <input name="address_line" class="w-full border rounded px-3 py-2" value="{{ old('address_line') }}">
        </div>
        <div class="mb-3">
          <label class="block text-sm">Ville</label>
          <input name="city" class="w-full border rounded px-3 py-2" value="{{ old('city') }}">
        </div>
        <div class="mb-3">
          <label class="block text-sm">Notes (optionnel)</label>
          <textarea name="notes" class="w-full border rounded px-3 py-2" rows="3">{{ old('notes') }}</textarea>
        </div>

        <h2 class="font-semibold mt-4 mb-2">Méthode de paiement</h2>
        <div class="space-y-2">
          <label class="flex items-center gap-2">
            <input type="radio" name="payment_method" value="COD" checked>
            <span>Paiement à la livraison </span>
          </label>
          <label class="flex items-center gap-2">
            <input type="radio" name="payment_method" value="MOBILE_MONEY">
            <span>Paiement (Wave/Orange) </span>
          </label>
          <label class="flex items-center gap-2">
            <input type="radio" name="payment_method" value="CARD">
            <span>Carte bancaire </span>
          </label>
        </div>

        <button class="mt-4 px-4 py-2 rounded bg-black text-white">Confirmer la commande</button>
      </form>
    </div>

    <div class="bg-white p-4 rounded-lg border">
      <h2 class="font-semibold mb-3">Récapitulatif</h2>
      <ul class="divide-y">
        @foreach($items as $it)
          @php $line = (float)$it['price'] * (int)$it['quantity']; @endphp
          <li class="py-2 flex justify-between">
            <span>{{ $it['name'] }} × {{ $it['quantity'] }}</span>
            <span>{{ number_format($line,0,',',' ') }} FCFA</span>
          </li>
        @endforeach
      </ul>
      <div class="mt-3 border-t pt-3 space-y-1">
        <div class="flex justify-between"><span>Sous-total</span><span>{{ number_format($subtotal,0,',',' ') }} FCFA</span></div>
        <div class="flex justify-between"><span>Taxe</span><span>{{ number_format($tax,0,',',' ') }} FCFA</span></div>
        <div class="flex justify-between"><span>Remise</span><span>-{{ number_format($discount,0,',',' ') }} FCFA</span></div>
        <div class="flex justify-between font-semibold text-lg"><span>Total</span><span>{{ number_format($total,0,',',' ') }} FCFA</span></div>
      </div>
    </div>
  </div>
  @endif
</div>
@endsection
