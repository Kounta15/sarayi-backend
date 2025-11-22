<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('products', 'category_id')) {
            Schema::table('products', function (Blueprint $table) {
                // uuid nullable
                $table->uuid('category_id')->nullable()->after('id');
            });

            // (optionnel) FK si absente
            // DB::statement('ALTER TABLE products
            //   ADD CONSTRAINT products_category_id_foreign
            //   FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL');
        }
        // sinon : ne rien faire -> la migration passera et sera marquée "run"
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'category_id')) {
            Schema::table('products', function (Blueprint $table) {
                // si tu avais posé une FK, drop-la d’abord
                // $table->dropForeign(['category_id']);
                $table->dropColumn('category_id');
            });
        }
    }
};
