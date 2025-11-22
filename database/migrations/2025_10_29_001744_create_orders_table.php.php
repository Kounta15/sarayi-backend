<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('orders', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('code', 20)->unique();          // ex: ISI-AB12CD
            $t->uuid('user_id')->nullable()->index();

            // Infos client (si déconnecté)
            $t->string('name')->nullable();
            $t->string('email')->nullable();
            $t->string('phone')->nullable();

            // Adresse (simple)
            $t->string('address_line')->nullable();
            $t->string('city')->nullable();
            $t->string('notes')->nullable();

            // Montants
            $t->string('currency', 3)->default('XOF');
            $t->decimal('subtotal', 12, 2)->default(0);
            $t->decimal('tax', 12, 2)->default(0);
            $t->decimal('discount', 12, 2)->default(0);
            $t->decimal('total', 12, 2)->default(0);

            // États
            $t->string('status', 20)->default('PENDING');            // PENDING, CONFIRMED, PREPARING, READY, SHIPPED, DELIVERED, CANCELED
            $t->string('payment_method', 20)->default('COD');        // COD, MOBILE_MONEY, CARD
            $t->string('payment_status', 20)->default('UNPAID');     // UNPAID, PAID, FAILED, REFUNDED

            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('orders');
    }
};
