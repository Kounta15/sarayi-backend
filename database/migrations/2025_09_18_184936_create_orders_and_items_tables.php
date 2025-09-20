<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Domains\Orders\Enums\OrderStatus;

return new class extends Migration {
  public function up(): void {
    Schema::create('orders', function(Blueprint $t){
      $t->id();
      $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
      $t->foreignId('address_id')->nullable()->constrained()->nullOnDelete();
      $t->string('code')->unique(); // ex ORD-2025-00001
      $t->decimal('subtotal',10,2)->default(0);
      $t->decimal('delivery_fee',10,2)->default(0);
      $t->decimal('discount_total',10,2)->default(0);
      $t->decimal('total',10,2)->default(0);
      $t->string('status')->default(OrderStatus::PENDING->value);
      $t->timestamp('confirmed_at')->nullable();
      $t->timestamp('delivered_at')->nullable();
      $t->timestamps();
    });
    Schema::create('order_items', function(Blueprint $t){
      $t->id();
      $t->foreignId('order_id')->constrained()->cascadeOnDelete();
      $t->foreignId('product_id')->constrained()->restrictOnDelete();
      $t->unsignedInteger('quantity');
      $t->decimal('unit_price',10,2);
      $t->decimal('line_total',10,2);
      $t->jsonb('selected_options')->nullable();
      $t->timestamps();
    });
  }
  public function down(): void { Schema::dropIfExists('order_items'); Schema::dropIfExists('orders'); }
};
