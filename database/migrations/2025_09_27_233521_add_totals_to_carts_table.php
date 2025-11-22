<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            // si tu préfères les cents: remplace decimal(10,2) par integer avec *_cents
            if (!Schema::hasColumn('carts', 'subtotal')) {
                $table->decimal('subtotal', 10, 2)->default(0)->after('currency');
            }
            if (!Schema::hasColumn('carts', 'delivery_fee')) {
                $table->decimal('delivery_fee', 10, 2)->default(0)->after('subtotal');
            }
            if (!Schema::hasColumn('carts', 'discount_total')) {
                $table->decimal('discount_total', 10, 2)->default(0)->after('delivery_fee');
            }
            if (!Schema::hasColumn('carts', 'total')) {
                $table->decimal('total', 10, 2)->default(0)->after('discount_total');
            }
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            if (Schema::hasColumn('carts', 'total')) $table->dropColumn('total');
            if (Schema::hasColumn('carts', 'discount_total')) $table->dropColumn('discount_total');
            if (Schema::hasColumn('carts', 'delivery_fee')) $table->dropColumn('delivery_fee');
            if (Schema::hasColumn('carts', 'subtotal')) $table->dropColumn('subtotal');
        });
    }
};
