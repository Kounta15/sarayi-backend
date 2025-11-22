{{-- resources/views/client/menu.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Menu · ISI-FOOD</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    body{margin:0;font-family:system-ui,Segoe UI,Roboto;background:#faf7f4;color:#1b120c}
    .wrap{max-width:1100px;margin:24px auto;padding:0 16px}
    .chips{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 16px}
    .chip{padding:6px 12px;border:1px solid #ead7c8;border-radius:999px;background:#fff;text-decoration:none;color:#1b120c}
    .chip.active{background:#1b120c;color:#fff;border-color:#1b120c}
    .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:16px}
    .card{background:#fff;border:1px solid #ead7c8;border-radius:12px;padding:12px}
    .img{width:100%;height:180px;object-fit:cover;border-radius:10px;border:1px solid #ead7c8}
    .muted{color:#6b5246;font-size:12px}
    .price{font-weight:700}
    .row-form{display:flex;gap:8px;align-items:center;margin-top:.5rem}
    .qty{width:70px;padding:6px;border:1px solid #ead7c8;border-radius:8px}
    .btn{cursor:pointer;padding:6px 12px;border-radius:999px;border:1px solid #1b120c;background:#1b120c;color:#fff}
  </style>
</head>
<body>
<div class="wrap">
  <h1>🍽️ Menu</h1>

  <div class="chips">
    <a class="chip {{ empty($catSlug) ? 'active' : '' }}" href="{{ route('menu') }}">Toutes</a>
    @foreach($categories as $c)
      <a class="chip {{ $catSlug === $c->slug ? 'active' : '' }}"
         href="{{ route('menu', ['cat' => $c->slug]) }}"
         style="display:inline-flex;align-items:center;gap:8px">
        @if(!empty($c->display_image ?? $c->image_path))
          <img src="{{ asset($c->display_image ?? $c->image_path) }}" alt=""
               style="width:18px;height:18px;border-radius:50%;object-fit:cover">
        @endif
        {{ $c->name }}
      </a>
    @endforeach
  </div>
  

  @if($products->count())
    <div class="grid">
      @foreach($products as $p)
        @php
          $img   = $p->display_image ?? $p->image_path ?? $p->image_url;
          $price = $p->display_price ?? ($p->price ?? $p->prix ?? 0);
        @endphp
        <div class="card">
          @if($img)
            <img class="img" src="{{ asset($img) }}" alt="{{ $p->name }}">
          @endif

          <h3 style="margin:.5rem 0">{{ $p->name }}</h3>
          @if($p->description)
            <div class="muted">{{ $p->description }}</div>
          @endif

          <div class="price" style="margin-top:.5rem">
            {{ number_format($price, 0, ',', ' ') }} FCFA
          </div>

          {{-- Ajouter au panier (POST + CSRF) --}}
        <form action="{{ route('cart.add') }}" method="POST" class="row-form">
       @csrf
       <input type="hidden" name="product_id" value="{{ $p->id }}">
        <input class="qty" type="number" name="qty" value="1" min="1">
        <button type="submit" class="btn">Ajouter au panier</button>
       </form>

        </div>
      @endforeach
    </div>

    <div style="margin-top:12px">
      {{ $products->withQueryString()->links() }}
    </div>
  @else
    <p class="muted">Aucun produit actif pour le moment.</p>
  @endif
</div>
</body>
</html>
