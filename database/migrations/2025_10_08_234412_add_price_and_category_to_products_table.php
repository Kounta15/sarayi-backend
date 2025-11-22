<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'price')) {
                $table->integer('price')->nullable()->after('name');
            }
            if (!Schema::hasColumn('products', 'category')) {
                $table->string('category', 100)->nullable()->after('price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
         if (!Schema::hasColumn('products','price'))    $table->integer('price')->default(0);
         if (!Schema::hasColumn('products','category')) $table->string('category')->nullable();
      });

    }
};
