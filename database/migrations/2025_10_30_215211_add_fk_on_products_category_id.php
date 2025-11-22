<?php

// database/migrations/xxxx_add_fk_on_products_category_id.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void {
        // Si la contrainte n’existe pas encore, on la crée
        $exists = DB::select("
            SELECT 1
            FROM pg_constraint
            WHERE conname = 'products_category_id_foreign'
        ");

        if (empty($exists)) {
            DB::statement("
                ALTER TABLE products
                ADD CONSTRAINT products_category_id_foreign
                FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
            ");
        }
    }
    public function down(): void {
        DB::statement("ALTER TABLE products DROP CONSTRAINT IF EXISTS products_category_id_foreign");
    }
};
