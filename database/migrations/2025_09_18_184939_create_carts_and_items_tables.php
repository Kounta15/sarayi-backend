<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('session_id')->nullable()->index(); // panier invité

            $t->decimal('subtotal', 10, 2)->default(0);
            $t->decimal('delivery_fee', 10, 2)->default(0);
            $t->decimal('discount_total', 10, 2)->default(0);
            $t->decimal('total', 10, 2)->default(0);
            $t->string('status')->default('OPEN'); // OPEN | ORDERED | ABANDONED
            $t->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->foreignUuid('cart_id')->constrained('carts')->cascadeOnDelete();
            $t->foreignUuid('product_id')->constrained('products')->restrictOnDelete();
            $t->unsignedInteger('quantity');
            $t->decimal('unit_price', 10, 2);
            $t->decimal('line_total', 10, 2);
            $t->jsonb('options')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
    }
};
