<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <title>{{ $product->exists ? 'Modifier' : 'Créer' }} un produit · ISI-FOOD</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    :root{ --line:#ead7c8; --paper:#fff; --muted:#6b5246; --brown:#6b3e2e; --radius:14px; }
    body{ margin:0; font-family: system-ui, -apple-system, Segoe UI, Roboto; background:#faf7f4; color:#1b120c; }
    .wrap{ max-width:760px; margin:24px auto; padding:0 16px; }
    h1{ margin:0 0 12px; color:var(--brown) }
    .card{ background:var(--paper); border:1px solid var(--line); border-radius:var(--radius); padding:16px; }
    .grid{ display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .grid-1{ display:grid; grid-template-columns:1fr; gap:12px; }
    label{ font-size:13px; color:var(--muted) }
    input,textarea{ width:100%; height:40px; padding:0 12px; border:1px solid var(--line); border-radius:10px; background:#fff; }
    textarea{ height:110px; padding:10px 12px; resize:vertical; }
    .row{ display:flex; align-items:center; gap:10px; }
    .btn{ height:40px; padding:0 16px; border:0; border-radius:10px; background:linear-gradient(90deg,#6b3e2e,#8a513b); color:#fff; font-weight:700; }
    .a{ padding:8px 12px; border-radius:10px; border:1px solid var(--line); background:#fff; text-decoration:none; }
    .muted{ color:var(--muted); font-size:12px }
    .img{ width:140px; height:100px; object-fit:cover; border-radius:10px; border:1px solid var(--line) }
  </style>
</head>
<body>
  <div class="wrap">
    <h1>{{ $product->exists ? 'Modifier le produit' : 'Nouveau produit' }}</h1>

    @if ($errors->any())
      <div class="card" style="border-color:#eab308; background:#fffbeb; margin-bottom:12px">
        <strong>Veuillez corriger :</strong>
        <ul>
          @foreach($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" enctype="multipart/form-data"
          action="{{ $product->exists ? route('admin.products.update',$product) : route('admin.products.store') }}">
      @csrf
      @if($product->exists) @method('PUT') @endif

      <div class="card grid">
        <div>
          <label>Nom</label>
          <input name="name" value="{{ old('name',$product->name) }}" required>
        </div>
        <div>
          <label>Slug</label>
          <input name="slug" value="{{ old('slug',$product->slug) }}" placeholder="auto si vide">
        </div>

        <div>
          <label>Prix (FCFA)</label>
          <input type="number" min="0" step="1" name="price" value="{{ old('price',$product->price) }}" required>
        </div>
        <div class="row" style="align-items:end">
          <div style="flex:1">
            <label>Image</label>
            <input type="file" name="image" accept="image/*">
          </div>
          @if($product->image_path)
            <img class="img" src="{{ asset('storage/'.$product->image_path) }}" alt="">
          @endif
        </div>

        <div class="grid-1" style="grid-column:1 / -1">
          <label>Description</label>
          <textarea name="description">{{ old('description',$product->description) }}</textarea>
        </div>

        <div class="row" style="grid-column:1 / -1">
          <label><input type="checkbox" name="is_active" value="1"
            @checked(old('is_active',$product->is_active))> Actif</label>
          <span class="muted">Décoche pour masquer le produit</span>
        </div>
      </div>

      <div class="row" style="margin-top:12px">
        <button class="btn" type="submit">{{ $product->exists ? 'Enregistrer' : 'Créer' }}</button>
        <a class="a" href="{{ route('admin.products.index') }}">Annuler</a>
      </div>
    </form>
  </div>
</body>
</html>
