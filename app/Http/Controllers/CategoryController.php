<?php

namespace App\Http\Controllers;

use App\Http\Requests\CategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string)$request->get('q'));
        $categories = Category::query()
            ->when($q, fn($sql) => $sql->where('libelle','ilike',"%{$q}%"))
            ->orderBy('libelle')
            ->paginate(12)
            ->withQueryString();

        return view('categories.index', compact('categories','q'));
    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(CategoryRequest $request)
    {
        Category::create($request->validated());
        return redirect()->route('categories.index')->with('ok','Catégorie ajoutée.');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $category->update($request->validated());
        return redirect()->route('categories.index')->with('ok','Catégorie mise à jour.');
    }

    public function destroy(Category $category)
    {
        // Désactivation plutôt que suppression physique
        $category->update(['actif' => false]);
        return back()->with('ok','Catégorie désactivée.');
    }
}
