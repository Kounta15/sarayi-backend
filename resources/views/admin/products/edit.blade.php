@extends('layouts.app')

@section('title','Éditer produit · Admin')

@section('content')
<div class="container mx-auto p-6">
  <h1 class="text-2xl font-bold mb-6">Éditer : {{ $product->name }}</h1>

  @if(session('success'))
    <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
  @endif

  @if ($errors->any())
    <div class="mb-4 p-3 rounded bg-red-100 text-red-800">
      <ul class="list-disc ml-5">
        @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('admin.products.update',$product) }}" method="post" enctype="multipart/form-data" class="space-y-4 bg-white p-6 rounded-lg shadow">
    @csrf @method('PUT')

    <div>
      <label class="block text-sm font-medium mb-1">Nom *</label>
      <input type="text" name="name" value="{{ old('name',$product->name) }}" class="w-full border rounded-lg px-3 py-2" required>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Prix (FCFA) *</label>
      <input type="number" name="price" value="{{ old('price',$product->display_price ?? $product->price ?? $product->prix) }}" class="w-full border rounded-lg px-3 py-2" min="0" required>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Description</label>
      <textarea name="description" rows="4" class="w-full border rounded-lg px-3 py-2">{{ old('description',$product->description) }}</textarea>
    </div>

    <div class="flex items-center gap-3">
      <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active',$product->is_active) ? 'checked' : '' }}>
      <label for="is_active" class="text-sm">Activer ce produit</label>
    </div>

    <div>
      <label class="block text-sm font-medium mb-1">Image</label>
      @if($product->display_image ?? $product->image_path ?? $product->image_url)
        <img src="{{ asset($product->display_image ?? $product->image_path ?? $product->image_url) }}" class="w-40 h-28 object-cover rounded mb-2">
      @endif
      <input type="file" name="image" accept="image/*" class="w-full border rounded-lg px-3 py-2">
      <p class="text-xs text-gray-500 mt-1">Laisser vide pour conserver l’image actuelle.</p>
    </div>

    <div class="pt-4">
      <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded bg-gray-200 hover:bg-gray-300">Retour</a>
      <button class="px-4 py-2 rounded bg-blue-600 text-white hover:bg-blue-700">Mettre à jour</button>
    </div>
  </form>
</div>
@endsection
