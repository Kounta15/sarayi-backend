@extends('layouts.app')

@section('title','Produits · Admin')

@section('content')
<div class="container mx-auto p-6">
  <div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">Produits</h1>
    <a href="{{ route('admin.products.create') }}" class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700">Nouveau produit</a>
  </div>

  @if(session('success'))
    <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
  @endif

  <form method="get" class="mb-6">
    <div class="flex gap-2">
      <input type="text" name="q" value="{{ $q }}" placeholder="Rechercher..." class="flex-1 border rounded-lg px-3 py-2">
      <button class="px-4 py-2 rounded-lg bg-gray-700 text-white hover:bg-gray-800">Filtrer</button>
    </div>
  </form>

  @if($products->isEmpty())
    <p>Aucun produit trouvé.</p>
  @else
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      @foreach($products as $p)
      <div class="border rounded-lg p-4 bg-white shadow-sm">
        <img src="{{ asset($p->display_image ?? $p->image_path ?? $p->image_url) }}" alt="{{ $p->name }}" class="w-full h-40 object-cover rounded mb-3">
        <div class="flex items-start justify-between">
          <div>
            <h3 class="text-lg font-semibold">{{ $p->name }}</h3>
            <div class="text-sm text-gray-500">{{ $p->slug }}</div>
          </div>
          <span class="px-2 py-1 text-xs rounded {{ $p->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
            {{ $p->is_active ? 'Actif' : 'Inactif' }}
          </span>
        </div>

        @if($p->description)
          <p class="text-sm text-gray-700 mt-2 line-clamp-3">{{ $p->description }}</p>
        @endif

        <div class="mt-3 font-bold">{{ number_format($p->display_price ?? ($p->price ?? $p->prix), 0, ',', ' ') }} FCFA</div>

        <div class="mt-4 flex items-center gap-2">
          <a href="{{ route('admin.products.edit',$p) }}" class="px-3 py-2 rounded bg-amber-500 text-white hover:bg-amber-600 text-sm">Éditer</a>

          <form action="{{ route('admin.products.toggle',$p) }}" method="post">
            @csrf @method('PATCH')
            <button class="px-3 py-2 rounded {{ $p->is_active ? 'bg-gray-600 hover:bg-gray-700' : 'bg-green-600 hover:bg-green-700' }} text-white text-sm">
              {{ $p->is_active ? 'Désactiver' : 'Activer' }}
            </button>
          </form>

          <form action="{{ route('admin.products.destroy',$p) }}" method="post" onsubmit="return confirm('Supprimer ce produit ?')">
            @csrf @method('DELETE')
            <button class="px-3 py-2 rounded bg-red-600 hover:bg-red-700 text-white text-sm">Supprimer</button>
          </form>
        </div>
      </div>
      @endforeach
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
  @endif
</div>
@endsection
