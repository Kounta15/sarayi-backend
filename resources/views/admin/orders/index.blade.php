@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto p-6">
  <h1 class="text-2xl font-semibold mb-4">Commandes</h1>

  @if(session('ok'))
    <div class="mb-4 rounded border border-green-200 bg-green-50 px-4 py-2 text-green-800">
      {{ session('ok') }}
    </div>
  @endif

  <form class="mb-4 flex gap-2">
    <select name="status" class="border rounded px-3 py-2">
      <option value="">-- Filtrer par statut --</option>
      @php($statuses = ['PENDING','CONFIRMED','IN_PREPARATION','READY','ASSIGNED','DELIVERED','CANCELLED'])
      @foreach($statuses as $s)
        <option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>
      @endforeach
    </select>
    <button class="px-4 py-2 rounded bg-black text-white">Filtrer</button>
  </form>

  <div class="bg-white border rounded overflow-hidden">
    <table class="w-full border-collapse">
      <thead class="bg-gray-50">
        <tr class="text-left">
          <th class="p-3">Code</th>
          <th class="p-3">Client</th>
          <th class="p-3">Total</th>
          <th class="p-3">Statut</th>
          <th class="p-3">Paiement</th>
          <th class="p-3"></th>
        </tr>
      </thead>
      <tbody>
        @forelse($orders as $o)
          <tr class="border-t">
            <td class="p-3 font-medium">{{ $o->code }}</td>
            <td class="p-3">{{ $o->name }}<br><span class="text-xs text-gray-500">{{ $o->phone }}</span></td>
            <td class="p-3">{{ number_format($o->total,0,',',' ') }} {{ $o->currency }}</td>
            <td class="p-3"><span class="text-xs px-2 py-1 rounded bg-gray-100">{{ $o->status }}</span></td>
            <td class="p-3"><span class="text-xs px-2 py-1 rounded bg-gray-100">{{ $o->payment_status }}</span></td>
            <td class="p-3">
              <a class="text-indigo-600" href="{{ route('admin.orders.show', $o) }}">Détails →</a>
              
            </td>
          </tr>
        @empty
          <tr><td class="p-3" colspan="6">Aucune commande.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="mt-4">{{ $orders->links() }}</div>
</div>
@endsection
