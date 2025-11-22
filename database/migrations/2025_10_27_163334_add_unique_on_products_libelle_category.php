<?php

// database/migrations/xxxx_xx_xx_xxxxxx_add_unique_on_products_libelle_category.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $t) {
            $t->unique(['category_id','libelle']);
        });
    }
    public function down(): void
    {
        Schema::table('products', function (Blueprint $t) {
            $t->dropUnique(['products_category_id_libelle_unique']);
        });
    }
};
