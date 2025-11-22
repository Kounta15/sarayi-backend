@extends('layouts.app')

@section('title', 'Mon panier')

@section('content')
<div class="wrap">
  <h1>🧺 Mon panier</h1>

  @if(session('ok'))
    <div style="background:#e7f6ec;border:1px solid #b6e2c0;padding:10px;border-radius:8px;margin:10px 0">
      {{ session('ok') }}
    </div>
  @endif

  @if($items->isEmpty())
    <p>Votre panier est vide.</p>
  @else
    <table style="width:100%;border-collapse:collapse">
      <thead>
        <tr>
          <th style="text-align:left;padding:8px;border-bottom:1px solid #eee">Produit</th>
          <th style="text-align:right;padding:8px;border-bottom:1px solid #eee">PU</th>
          <th style="text-align:center;padding:8px;border-bottom:1px solid #eee">Qté</th>
          <th style="text-align:right;padding:8px;border-bottom:1px solid #eee">Total</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
      @foreach($items as $it)
        <tr>
          <td style="padding:8px">
            {{ $it->product->name }}
          </td>
          <td style="padding:8px;text-align:right">
            {{ number_format($it->unit_price,0,',',' ') }} FCFA
          </td>
          <td style="padding:8px;text-align:center">
            <form action="{{ route('cart.update', $it) }}" method="post" style="display:inline-flex;gap:6px">
              @csrf @method('PATCH')
              <input type="number" name="qty" value="{{ $it->qty }}" min="1" max="99" style="width:64px">
              <button>OK</button>
            </form>
          </td>
          <td style="padding:8px;text-align:right">
            {{ number_format($it->total,0,',',' ') }} FCFA
          </td>
          <td style="padding:8px;text-align:right">
            <form action="{{ route('cart.remove', $it) }}" method="post" onsubmit="return confirm('Supprimer ?')">
              @csrf @method('DELETE')
              <button style="color:#a00">Supprimer</button>
            </form>
          </td>
        </tr>
      @endforeach
      </tbody>
      <tfoot>
        <tr>
          <td colspan="3" style="padding:8px;text-align:right;font-weight:700">Total</td>
          <td style="padding:8px;text-align:right;font-weight:700">
            {{ number_format($cart->total,0,',',' ') }} FCFA
          </td>
          <td></td>
        </tr>
      </tfoot>
    </table>

    <div style="margin-top:12px;display:flex;gap:12px">
      <form action="{{ route('cart.clear') }}" method="post" onsubmit="return confirm('Vider le panier ?')">
        @csrf @method('DELETE')
        <button>Vider</button>
      </form>

      {{-- Bouton "Passer la commande" (on implémentera /checkout juste après) --}}
      {{-- <a href="{{ route('checkout') }}" class="chip">Passer la commande</a> --}}
    </div>
  @endif
</div>
@endsection
