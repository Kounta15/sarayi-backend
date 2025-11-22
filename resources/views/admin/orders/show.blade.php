@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto p-6">
  <h1 class="text-2xl font-semibold mb-4">Commande {{ $order->code }}</h1>

  @if(session('ok'))
    <div class="mb-4 rounded border border-green-200 bg-green-50 px-4 py-2 text-green-800">
      {{ session('ok') }}
    </div>
  @endif

  <div class="grid md:grid-cols-2 gap-6">
    <div class="bg-white border rounded p-4">
      <h2 class="font-semibold mb-2">Client</h2>
      <div>{{ $order->name }}</div>
      <div class="text-sm text-gray-600">{{ $order->email }}</div>
      <div class="text-sm">{{ $order->phone }}</div>
      <div class="mt-2 text-sm">{{ $order->address_line }}, {{ $order->city }}</div>
      @if($order->notes)
        <div class="text-sm mt-2 italic">{{ $order->notes }}</div>
      @endif
    </div>

    <div class="bg-white border rounded p-4">
      <h2 class="font-semibold mb-2">Statuts</h2>
      <div class="mb-2">Commande : <b>{{ $order->status }}</b></div>
      <div class="mb-4">Paiement : <b>{{ $order->payment_status }}</b></div>

      <form method="post" action="{{ route('admin.orders.status', $order) }}" class="flex flex-col gap-2">
        @csrf @method('PATCH')
        <label class="text-sm">Nouveau statut commande</label>
        <select name="status" class="border rounded px-3 py-2" required>
          @php($statuses = ['PENDING','CONFIRMED','IN_PREPARATION','READY','ASSIGNED','DELIVERED','CANCELLED'])
          @foreach($statuses as $s)
            <option value="{{ $s }}" @selected($order->status===$s)>{{ $s }}</option>
          @endforeach
        </select>

        <label class="text-sm mt-2">Statut paiement (optionnel)</label>
        <select name="payment_status" class="border rounded px-3 py-2">
          <option value="">(inchangé)</option>
          <option value="UNPAID" @selected($order->payment_status==='UNPAID')>UNPAID</option>
          <option value="PAID"   @selected($order->payment_status==='PAID')>PAID</option>
          <option value="REFUNDED" @selected($order->payment_status==='REFUNDED')>REFUNDED</option>
        </select>

        <button class="mt-3 px-4 py-2 rounded bg-black text-white">Mettre à jour</button>
      </form>
    </div>
  </div>

  <div class="bg-white border rounded p-4 mt-6 overflow-auto">
    <h2 class="font-semibold mb-2">Articles</h2>
    <table class="w-full border-collapse">
      <thead class="bg-gray-50">
        <tr class="text-left">
          <th class="p-2">Produit</th>
          <th class="p-2">PU</th>
          <th class="p-2">Qté</th>
          <th class="p-2">Total</th>
        </tr>
      </thead>
      <tbody>
        @foreach($order->items as $it)
          <tr class="border-t">
            <td class="p-2">{{ $it->name }}</td>
            <td class="p-2">{{ number_format($it->price,0,',',' ') }} {{ $order->currency }}</td>
            <td class="p-2">{{ $it->quantity }}</td>
            <td class="p-2">{{ number_format($it->total,0,',',' ') }} {{ $order->currency }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>

    <div class="text-right mt-4">
      <div>Sous-total : <b>{{ number_format($order->subtotal,0,',',' ') }} {{ $order->currency }}</b></div>
      <div>TVA : <b>{{ number_format($order->tax,0,',',' ') }} {{ $order->currency }}</b></div>
      <div>Remise : <b>{{ number_format($order->discount,0,',',' ') }} {{ $order->currency }}</b></div>
      <div class="text-lg">Total : <b>{{ number_format($order->total,0,',',' ') }} {{ $order->currency }}</b></div>
    </div>
  </div>
</div>
@endsection
