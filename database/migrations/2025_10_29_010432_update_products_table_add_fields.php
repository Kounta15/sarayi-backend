<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Si ta PK est string (ULID/UUID)
            if (!Schema::hasColumn('products', 'id')) {
                $table->ulid('id')->primary();
            }

            if (!Schema::hasColumn('products', 'name')) $table->string('name');
            if (!Schema::hasColumn('products', 'slug')) $table->string('slug')->unique();
            if (!Schema::hasColumn('products', 'description')) $table->text('description')->nullable();
            if (!Schema::hasColumn('products', 'price')) $table->unsignedInteger('price')->default(0);
            if (!Schema::hasColumn('products', 'image_path')) $table->string('image_path')->nullable();
            if (!Schema::hasColumn('products', 'is_active')) $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        // pas besoin de supprimer les colonnes pour un rollback simple
    }
};
