{{-- resources/views/client/cart/show.blade.php --}}
@extends('layouts.app')

@section('content')
<div class="container" style="max-width:900px;margin:20px auto">
  <h1>🛒 Panier</h1>

  @if(session('success'))
    <div style="padding:8px 12px;border:1px solid #c6f6d5;background:#f0fff4;color:#22543d;border-radius:8px;margin-bottom:12px">
      {{ session('success') }}
    </div>
  @endif

  @if($items->isEmpty())
    <p>Votre panier est vide.</p>
    <p><a href="{{ route('menu') }}" class="btn btn-dark">← Continuer mes achats</a></p>
  @else
    <div class="card" style="padding:12px;border:1px solid #ead7c8;border-radius:12px;background:#fff">
      <table style="width:100%;border-collapse:collapse">
        <thead>
          <tr style="text-align:left;border-bottom:1px solid #ead7c8">
            <th style="padding:8px">Produit</th>
            <th style="padding:8px">PU</th>
            <th style="padding:8px">Qté</th>
            <th style="padding:8px">Total</th>
          </tr>
        </thead>
        <tbody>
          @foreach($items as $it)
            @php
              $img   = $it['image'] ?? null;
              $name  = $it['name'] ?? 'Produit';
              $price = (float)($it['price'] ?? 0);
              $qty   = (int)($it['quantity'] ?? 1);
              $line  = $price * $qty;
            @endphp
            <tr style="border-bottom:1px solid #f3e7de">
              <td style="padding:8px;display:flex;align-items:center;gap:10px">
                @if($img)
                  <img src="{{ asset($img) }}" alt="" style="width:48px;height:48px;object-fit:cover;border-radius:8px;border:1px solid #ead7c8">
                @endif
                <span>{{ $name }}</span>
              </td>
              <td style="padding:8px">{{ number_format($price,0,',',' ') }} FCFA</td>
              <td style="padding:8px">{{ $qty }}</td>
              <td style="padding:8px;font-weight:600">{{ number_format($line,0,',',' ') }} FCFA</td>
            </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <td colspan="3" style="padding:12px;text-align:right;font-weight:700">Sous-total</td>
            <td style="padding:12px;font-weight:700">{{ number_format($subtotal,0,',',' ') }} FCFA</td>
          </tr>
        </tfoot>
      </table>
    </div>

    <div style="margin-top:16px;display:flex;gap:8px;justify-content:flex-end">
      <a href="{{ route('menu') }}" class="btn btn-outline-dark">← Continuer mes achats</a>
      @auth
        <a href="{{ route('checkout.show') }}" class="btn btn-dark">Passer au paiement →</a>
      @else
        <a href="{{ route('login') }}" class="btn btn-dark">Se connecter pour payer →</a>
      @endauth
    </div>
    @push('scripts')
  @vite('resources/js/cart.js')
@endpush
  @endif
</div>
@endsection
