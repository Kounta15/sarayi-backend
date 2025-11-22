<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>Menu · ISI-FOOD</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body{margin:0;font-family:system-ui,Segoe UI,Roboto;background:#faf7f4;color:#1b120c}
    .wrap{max-width:1100px;margin:24px auto;padding:0 16px}
    .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:16px}
    .card{background:#fff;border:1px solid #ead7c8;border-radius:12px;padding:12px}
    .img{width:100%;height:140px;object-fit:cover;border-radius:10px;border:1px solid #ead7c8}
    .muted{color:#6b5246;font-size:12px}
    .price{font-weight:700}
  </style>
</head>
<body>
<div class="wrap">
  <h1>🍽️ Menu</h1>

  @if($products->count())
    <div class="grid">
      @foreach($products as $p)
        <div class="card">
          @if($p->image_url)
             <img class="img" src="{{ $p->image_url }}" alt="{{ $p->name }}">
            @endif

          <h3 style="margin:.5rem 0">{{ $p->name }}</h3>
          <div class="muted">{{ $p->description }}</div>
          <div class="price" style="margin-top:.5rem">
            {{ number_format($p->price,0,',',' ') }} FCFA
          </div>
          {{-- plus tard: bouton "Ajouter au panier" --}}
        </div>
      @endforeach
    </div>

    <div style="margin-top:12px">{{ $products->links() }}</div>
  @else
    <p class="muted">Aucun produit actif pour le moment.</p>
  @endif
</div>
{{-- EXEMPLE D'UNE CARTE PRODUIT --}}
<div class="card h-100">
  <img class="img" src="{{ Storage::url($p->image_path) }}" alt="{{ $p->name }}">
  <div class="card-body d-flex flex-column">
    <h5 class="card-title">{{ $product->name ?? $product->libelle }}</h5>
    <p class="text-muted mb-2">{{ number_format($product->price ?? $product->prix, 0, ',', ' ') }} FCFA</p>

    <button class="btn btn-dark mt-auto add-to-cart"
            data-id="{{ $product->id }}">
      Ajouter au panier
    </button>
  </div>
</div>


</body>
</html>
