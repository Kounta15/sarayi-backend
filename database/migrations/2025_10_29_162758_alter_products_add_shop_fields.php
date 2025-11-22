<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Ajoute si absent (id déjà UUID chez toi, on ne touche pas)
            if (!Schema::hasColumn('products', 'slug')) {
                $table->string('slug')->unique()->nullable();
            }
            if (!Schema::hasColumn('products', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('products', 'price')) {
                $table->integer('price')->default(0);
            }
            if (!Schema::hasColumn('products', 'image_path')) {
                $table->string('image_path')->nullable();
            }
            if (!Schema::hasColumn('products', 'is_active')) {
                $table->boolean('is_active')->default(true)->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (Schema::hasColumn('products', 'slug'))       $table->dropColumn('slug');
            if (Schema::hasColumn('products', 'description'))$table->dropColumn('description');
            if (Schema::hasColumn('products', 'price'))      $table->dropColumn('price');
            if (Schema::hasColumn('products', 'image_path')) $table->dropColumn('image_path');
            if (Schema::hasColumn('products', 'is_active'))  $table->dropColumn('is_active');
        });
    }
};
