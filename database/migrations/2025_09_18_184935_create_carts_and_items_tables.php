<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('carts', function(Blueprint $t){
      $t->id();
      $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
      $t->uuid('guest_id')->nullable(); // pour client non connecté
      $t->timestamps();
    });
    Schema::create('cart_items', function(Blueprint $t){
      $t->id();
      $t->foreignId('cart_id')->constrained()->cascadeOnDelete();
      $t->foreignId('product_id')->constrained()->restrictOnDelete();
      $t->unsignedInteger('quantity');
      $t->decimal('unit_price',10,2);
      $t->jsonb('selected_options')->nullable();
      $t->timestamps();
    });
  }
  public function down(): void { Schema::dropIfExists('cart_items'); Schema::dropIfExists('carts'); }
};
