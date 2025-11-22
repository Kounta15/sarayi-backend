@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
  <h1 class="text-2xl font-semibold mb-4">Mes commandes</h1>

  <div class="bg-white border rounded overflow-hidden">
    <table class="w-full border-collapse">
      <thead class="bg-gray-50">
        <tr class="text-left">
          <th class="p-3">Code</th>
          <th class="p-3">Date</th>
          <th class="p-3">Statut</th>
          <th class="p-3">Paiement</th>
          <th class="p-3">Total</th>
          <th class="p-3"></th>
        </tr>
      </thead>
      <tbody>
        @forelse($orders as $o)
          <tr class="border-t">
            <td class="p-3 font-medium">{{ $o->code }}</td>
            <td class="p-3">{{ $o->created_at?->format('d/m/Y H:i') }}</td>
            <td class="p-3">{{ $o->status }}</td>
            <td class="p-3">{{ $o->payment_status }}</td>
            <td class="p-3">
              {{ number_format($o->total,0,',',' ') }} {{ $o->currency }}
            </td>
            <td class="p-3 space-x-3">
              {{-- Lien de suivi côté client (par code) --}}
              <a class="text-indigo-600" href="{{ route('orders.track', $o->code) }}">Suivre →</a>

              {{-- (Optionnel) lien admin visible uniquement si user est admin --}}
              @if(auth()->user()?->hasRole('admin'))
                {{-- Si tu as choisi la route par code : --}}
                <a class="text-gray-700" href="{{ route('admin.orders.show', $o->code) }}">Admin</a>

                {{-- OU si tu as gardé l’UUID : --}}
                {{-- <a class="text-gray-700" href="{{ route('admin.orders.show', $o->id) }}">Admin</a> --}}
              @endif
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
