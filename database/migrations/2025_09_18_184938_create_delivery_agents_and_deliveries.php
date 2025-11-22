<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // --------- DELIVERY AGENTS ----------
        Schema::create('delivery_agents', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->foreignUuid('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('vehicule')->nullable();
            $t->string('zone')->nullable();
            $t->boolean('disponible')->default(true);
            $t->timestamps();
        });

        // --------------- DELIVERIES ----------
        Schema::create('deliveries', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->foreignUuid('order_id')->constrained('orders')->cascadeOnDelete();
            $t->foreignUuid('delivery_agent_id')->nullable()->constrained('delivery_agents')->nullOnDelete();
            // ou, si tu relies directement au user livreur :
            // $t->foreignUuid('livreur_id')->nullable()->constrained('users')->nullOnDelete();

            $t->string('statut')->default('ASSIGNE'); // ASSIGNE | EN_CHEMIN | LIVREE | ECHEC
            $t->timestamp('date_affect')->nullable();
            $t->timestamp('date_depart')->nullable();
            $t->timestamp('date_arrivee')->nullable();
            $t->string('preuve_url')->nullable();
            $t->string('motif_echec')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deliveries');
        Schema::dropIfExists('delivery_agents');
    }
};
