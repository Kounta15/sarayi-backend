<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Product;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        // 1) Crée (ou récupère) les catégories
        $cats = collect([
            'Burgers', 'Pizzas', 'Tacos', 'Sandwichs', 'Desserts', 'Boissons'
        ])->mapWithKeys(function ($name) {
            $slug = Str::slug($name);
            $cat  = Category::firstOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'libelle' => $name]
            );
            return [$slug => $cat];
        });

        // 2) Associe chaque produit à une catégorie selon son nom
        Product::query()->get()->each(function ($p) use ($cats) {
            $n = Str::lower($p->name ?? $p->libelle ?? '');

            $slug = match (true) {
                str_contains($n, 'burger')   => 'burgers',
                str_contains($n, 'pizza')    => 'pizzas',
                str_contains($n, 'taco')     => 'tacos',
                str_contains($n, 'sandwich') => 'sandwichs',
                str_contains($n, 'pancake')  => 'desserts',
                str_contains($n, 'boisson')  => 'boissons',
                default => 'sandwichs',
            };

            $p->category_id = $cats[$slug]->id;
            $p->save();
        });
    }
}
