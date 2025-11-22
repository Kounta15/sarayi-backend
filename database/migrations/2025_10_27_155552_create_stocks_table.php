<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
       Schema::create('stocks', function (Blueprint $table) {
    $table->uuid('id')->primary();          // ou increments() si tu n’utilises pas d’UUID
    $table->foreignUuid('product_id')->constrained('products')->cascadeOnDelete();
    $table->integer('quantity')->default(0);
    $table->timestamps();
});

    }

    public function down(): void
    {
        Schema::dropIfExists('stocks');
    }
};
