<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;

use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ...

        $this->call(CategoriesSeeder::class);
        // 0) RÔLES (Spatie) — à créer AVANT toute assignation
        Role::firstOrCreate(['name' => 'admin',   'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'client',  'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'livreur', 'guard_name' => 'web']);

        // 1) Admin par défaut
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name'     => 'Admin',
                'password' => Hash::make('secret123'),
                'role'     => 'ADMIN', // ta colonne locale si tu la gardes
            ]
        );
        if (method_exists($admin, 'syncRoles')) {
            $admin->syncRoles(['admin']); // OK car rôles créés juste au-dessus
        }

        // 2) Catégorie démo
        $cat = Category::updateOrCreate(
            ['libelle' => 'Burgers'],
            ['description' => 'Burgers maison', 'actif' => true]

        );

        // 3) Produit démo — remplir TOUTES les variantes (FR/EN) + image non nulle
        Product::updateOrCreate(
            ['slug' => 'cheese-burger'],
            [
                'category_id' => $cat->id,

                'libelle'     => 'Cheese Burger',
                'name'        => 'Cheese Burger',

                'prix'        => 3500,
                'price'       => 3500,

                'actif'       => true,
                'is_active'   => true,

                'description' => 'Pain brioché, steak, fromage.',
                'image_url'   => 'images/menu/burger.jpg',  // mets un vrai fichier ici
                'image_path'  => 'images/menu/burger.jpg',
            ]
        );

        // 4) NE PAS appeler d’autres seeders qui ne respectent pas le schéma.
        // $this->call(ProductsTableSeeder::class);  // <-- laisses commenté
        // $this->call(DemoSeed::class);             // <-- laisses commenté
    }
}
