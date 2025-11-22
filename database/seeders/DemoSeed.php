<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DemoSeed extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // 1) Catégorie démo
        $categoryId = (string) Str::uuid();
        DB::table('categories')->updateOrInsert(['id' => $categoryId], [
            'id'         => $categoryId,
            'libelle'    => 'Burgers',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        // 2) Produit démo (NOTE: on met bien les 2 variantes + image non nulle)
        $productId = (string) Str::uuid();
        DB::table('products')->updateOrInsert(['id' => $productId], [
            'id'          => $productId,
            'category_id' => $categoryId,

            // Libellés
            'libelle'     => 'Cheese Burger',
            'name'        => 'Cheese Burger',

            // Prix
            'prix'        => 3500,
            'price'       => 3500,

            // Actif
            'actif'       => true,
            'is_active'   => true,

            // Description
            'description' => 'Pain brioché, steak, fromage.',

            // Image (assure un chemin non NULL; adapte si besoin)
            'image_url'   => 'images/menu/burger.jpg',
            'image_path'  => 'images/menu/burger.jpg',

            // Slug
            'slug'        => Str::slug('Cheese Burger-'.Str::random(5)),

            'created_at'  => $now,
            'updated_at'  => $now,
        ]);

        // 3) Stock démo optionnel si tu as la table `stocks`
        DB::table('stocks')->updateOrInsert(['product_id' => $productId], [
            'product_id' => $productId,
            'quantite'   => 25,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
