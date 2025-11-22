{{-- resources/views/client/orders/track.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto bg-white border rounded-lg p-4">
  <h1 class="text-xl font-semibold mb-3">Commande {{ $order->code }}</h1>

  <table class="w-full text-sm border-collapse">
    <thead>
      <tr class="border-b">
        <th class="text-left py-2">Produit</th>
        <th class="text-right py-2">PU</th>
        <th class="text-right py-2">Qté</th>
        <th class="text-right py-2">Total</th>
      </tr>
    </thead>
    <tbody>
      @foreach($items as $it)
        <tr class="border-b">
          <td class="py-2">{{ $it->name }}</td>
          <td class="py-2 text-right">{{ number_format($it->unit_price,0,',',' ') }} FCFA</td>
          <td class="py-2 text-right">{{ $it->quantity }}</td>
          <td class="py-2 text-right">{{ number_format($it->line_total,0,',',' ') }} FCFA</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="mt-4 text-right">
    <div>Sous-total : <b>{{ number_format($order->subtotal,0,',',' ') }} FCFA</b></div>
    <div>TVA : <b>{{ number_format($order->tax,0,',',' ') }} FCFA</b></div>
    <div>Remise : <b>{{ number_format($order->discount,0,',',' ') }} FCFA</b></div>
    <div class="text-lg">Total : <b>{{ number_format($order->total,0,',',' ') }} FCFA</b></div>
  </div>
</div>
@endsection
