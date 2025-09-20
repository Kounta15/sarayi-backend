<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('categories', function(Blueprint $t){
      $t->id(); $t->string('name'); $t->boolean('is_active')->default(true); $t->timestamps();
    });
    Schema::create('products', function(Blueprint $t){
      $t->id();
      $t->foreignId('category_id')->constrained()->restrictOnDelete();
      $t->string('name'); $t->text('description')->nullable();
      $t->integer('prep_time_minutes')->default(10);
      $t->decimal('price',10,2);
      $t->boolean('is_active')->default(true);
      $t->jsonb('options')->nullable(); // ex: tailles/sauces
      $t->timestamps();
    });
  }
  public function down(): void {
    Schema::dropIfExists('products'); Schema::dropIfExists('categories');
  }
};
