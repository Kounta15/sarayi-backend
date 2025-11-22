<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductStoreRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();
        $products = Product::query()
            ->when($q, fn($qq) => $qq->where(function($s) use ($q) {
                $s->where('name','ILIKE',"%$q%")
                  ->orWhere('libelle','ILIKE',"%$q%")
                  ->orWhere('description','ILIKE',"%$q%");
            }))
            ->orderByDesc('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.products.index', compact('products','q'));
    }

    public function create()
    {
        return view('admin.products.create');
    }

    public function store(ProductStoreRequest $request)
    {
        $data = $request->validated();

        // slug unique
        $base = Str::slug($data['name']);
        $slug = $base;
        $i = 1;
        while (Product::where('slug',$slug)->exists()) {
            $slug = $base.'-'.$i++;
        }
        $data['slug'] = $slug;

        // image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('images/menu', 'public');
            $data['image_path'] = 'storage/'.$path; // URL publique
            $data['image_url']  = $data['image_path'];
        }

        $data['libelle']   = $data['libelle'] ?? $data['name'];
        $data['prix']      = $data['price'];
        $data['actif']     = $data['is_active'];

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success','Produit créé avec succès.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    public function update(ProductUpdateRequest $request, Product $product)
    {
        $data = $request->validated();

        if (isset($data['name']) && empty($data['slug'])) {
            $product->slug = Str::slug($data['name']);
        }

        if ($request->hasFile('image')) {
            // supprimer l’ancienne si c’est dans storage/
            if ($product->image_path && str_starts_with($product->image_path, 'storage/')) {
                $rel = str_replace('storage/', '', $product->image_path);
                Storage::disk('public')->delete($rel);
            }
            $path = $request->file('image')->store('images/menu', 'public');
            $data['image_path'] = 'storage/'.$path;
            $data['image_url']  = $data['image_path'];
        }

        if (array_key_exists('price', $data)) $data['prix']  = $data['price'];
        if (array_key_exists('is_active',$data)) $data['actif'] = $data['is_active'];
        if (array_key_exists('name',$data) && !array_key_exists('libelle',$data)) {
            $data['libelle'] = $data['name'];
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success','Produit mis à jour.');
    }

    public function destroy(Product $product)
    {
        // suppression douce (optionnel) : tu peux softDelete si tu ajoutes SoftDeletes
        if ($product->image_path && str_starts_with($product->image_path, 'storage/')) {
            $rel = str_replace('storage/', '', $product->image_path);
            Storage::disk('public')->delete($rel);
        }
        $product->delete();

        return back()->with('success','Produit supprimé.');
    }

    public function toggle(Product $product)
    {
        $product->is_active = ! $product->is_active;
        $product->actif     = $product->is_active;
        $product->save();

        return back()->with('success', 'Statut du produit mis à jour.');
    }
}
