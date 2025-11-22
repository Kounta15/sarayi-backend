<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payments', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->uuid('order_id')->index();
            $t->string('provider', 30)->nullable();      // WAVE, ORANGE, CARD, COD
            $t->string('reference', 60)->nullable();     // ref du PSP
            $t->decimal('amount', 12, 2)->default(0);
            $t->string('status', 20)->default('INITIATED'); // INITIATED, SUCCEEDED, FAILED
            $t->timestamp('paid_at')->nullable();
            $t->jsonb('payload')->nullable();            // retour brut
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('payments');
    }
};
