<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // CATEGORIES (UUID)
        Schema::create('categories', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('libelle');
            $t->text('description')->nullable();
            $t->boolean('actif')->default(true);
            $t->timestamps();
        });

        // PRODUCTS (UUID + FK UUID -> categories)
        Schema::create('products', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->foreignUuid('category_id')->constrained('categories')->restrictOnDelete();

            $t->string('libelle');
            $t->decimal('prix', 10, 2);
            $t->boolean('actif')->default(true);
            $t->string('image_url')->nullable();

            $t->timestamps();
        });

        // (facultatif) SI tu as un STOCK séparé et qu’il est dans ce même fichier :
        // Schema::create('stocks', function (Blueprint $t) {
        //     $t->uuid('id')->primary();
        //     $t->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
        //     $t->integer('quantite')->default(0);
        //     $t->integer('seuil_alerte')->default(0);
        //     $t->timestamp('maj_at')->nullable();
        //     $t->timestamps();
        // });
    }

    public function down(): void
    {
        // drop dans l'ordre inverse des FK
        // Schema::dropIfExists('stocks');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
    }
};
