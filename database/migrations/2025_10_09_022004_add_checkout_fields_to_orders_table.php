<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Postgres : pas de "after()", c'est ok.
            if (!Schema::hasColumn('orders','payment_method')) {
                $table->string('payment_method', 50)->nullable();
            }
            // Si ces colonnes n’existent pas chez toi, on les ajoute aussi :
            if (!Schema::hasColumn('orders','customer_name')) {
                $table->string('customer_name', 120)->nullable();
            }
            if (!Schema::hasColumn('orders','customer_phone')) {
                $table->string('customer_phone', 30)->nullable();
            }
            if (!Schema::hasColumn('orders','delivery_address')) {
                $table->string('delivery_address')->nullable();
            }
            if (!Schema::hasColumn('orders','notes')) {
                $table->text('notes')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders','payment_method')) {
                $table->dropColumn('payment_method');
            }
            if (Schema::hasColumn('orders','customer_name')) {
                $table->dropColumn('customer_name');
            }
            if (Schema::hasColumn('orders','customer_phone')) {
                $table->dropColumn('customer_phone');
            }
            if (Schema::hasColumn('orders','delivery_address')) {
                $table->dropColumn('delivery_address');
            }
            if (Schema::hasColumn('orders','notes')) {
                $table->dropColumn('notes');
            }
        });
    }
};
