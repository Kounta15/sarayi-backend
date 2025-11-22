<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('order_items', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->uuid('order_id')->index();
            $t->uuid('product_id')->nullable();

            $t->string('name');
            $t->decimal('price', 12, 2);
            $t->integer('quantity');
            $t->decimal('total', 12, 2);
            $t->string('image')->nullable();

            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('order_items');
    }
};
