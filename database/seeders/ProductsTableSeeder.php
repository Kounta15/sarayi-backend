<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ProductsTableSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $items = [
            [
                'title' => 'Cheese Burger',
                'desc'  => 'Pain brioché, steak, fromage.',
                'price' => 3500,
                'img'   => 'images/menu/burger.jpg',
            ],
            [
                'title' => 'Burger Royal',
                'desc'  => 'Double steak, cheddar, sauce maison.',
                'price' => 4500,
                'img'   => 'images/menu/burger-royal.jpg',
            ],
            [
                'title' => 'Tacos Poulet',
                'desc'  => 'Poulet mariné, sauce fromagère.',
                'price'  => 4000,
                'img'    => 'images/menu/Tacos.jpg',
            ],
            [
                'title' => 'Pizza Reine',
                'desc'  => 'Tomate, jambon, champignons, mozzarella.',
                'price' => 6000,
                'img'   => 'images/menu/pizza-reine.jpg',
            ],
            [
                'title' => 'Sandwich Jambon',
                'desc'  => 'Jambon, salade, tomate, mayo.',
                'price' => 2500,
                'img'   => 'images/menu/sandwich.jpg',
            ],
        ];

        $rows = [];
        foreach ($items as $it) {
            $slug = Str::slug($it['title'].'-'.Str::random(5));
            $rows[] = [
                // clés communes
                'id'          => (string) Str::uuid(),
                'slug'        => $slug,
                'description' => $it['desc'],
                'created_at'  => $now,
                'updated_at'  => $now,

                // variantes libellé
                'libelle'     => $it['title'],
                'name'        => $it['title'],

                // variantes prix
                'prix'        => $it['price'],
                'price'       => $it['price'],

                // actif des 2 côtés
                'actif'       => true,
                'is_active'   => true,

                // image (2 variantes)
                'image_url'   => $it['img'],
                'image_path'  => $it['img'],

                // cat facultatives (laisse null si pas de FK)
                'category_id' => null,
                'category'    => null,
            ];
        }

        DB::table('products')->insert($rows);
    }
}
