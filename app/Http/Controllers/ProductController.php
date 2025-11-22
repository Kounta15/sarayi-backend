<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $products = Product::query()
            ->when($q, fn($qr) => $qr->where(function($w) use ($q) {
                $w->where('name','like',"%$q%")
                  ->orWhere('slug','like',"%$q%");
            }))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('produits.index', compact('products','q'));
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();

        // slug auto si absent
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);

        // upload fichier optionnel (vers public/images/menu)
        if ($request->hasFile('image')) {
            $filename = Str::slug(pathinfo($request->file('image')->getClientOriginalName(), PATHINFO_FILENAME))
                        .'-'.Str::random(6).'.'.$request->file('image')->extension();
            $request->file('image')->move(public_path('images/menu'), $filename);
            $data['image_path'] = $filename;
        }

        $data['is_active'] = (bool) ($data['is_active'] ?? true);

        Product::create($data);

        return back()->with('success', 'Produit créé.');
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?: Str::slug($data['name']);

        if ($request->hasFile('image')) {
            $filename = Str::slug(pathinfo($request->file('image')->getClientOriginalName(), PATHINFO_FILENAME))
                        .'-'.Str::random(6).'.'.$request->file('image')->extension();
            $request->file('image')->move(public_path('images/menu'), $filename);
            $data['image_path'] = $filename;
        }

        $data['is_active'] = (bool) ($data['is_active'] ?? $product->is_active);

        $product->update($data);

        return back()->with('success', 'Produit mis à jour.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return back()->with('success', 'Produit supprimé.');
    }

    public function toggle(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);
        return back()->with('success', 'Statut mis à jour.');
    }

    /**
     * Importer rapidement des produits à partir des images du dossier public/images/menu
     * Le nom = nom de fichier (sans extension), slug auto, prix = 0 (à éditer ensuite)
     */
    public function importFromFolder()
    {
        $dir = public_path('images/menu');
        if (! File::isDirectory($dir)) {
            return back()->with('error', "Dossier $dir introuvable.");
        }

        $files = collect(File::files($dir))
            ->filter(fn($f) => in_array(strtolower($f->getExtension()), ['jpg','jpeg','png','webp']));

        foreach ($files as $file) {
            $base = pathinfo($file->getFilename(), PATHINFO_FILENAME);
            $name = trim(str_replace(['_', '-'], ' ', $base));
            $slug = Str::slug($name);

            Product::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => ucwords($name),
                    'description' => null,
                    'price' => 0,
                    'image_path' => $file->getFilename(), // très important: image_path (pas imagee_path)
                    'is_active' => false,
                ]
            );
        }

        return back()->with('success', 'Import terminé.');
    }
}
