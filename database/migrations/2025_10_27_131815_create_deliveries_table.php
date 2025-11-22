<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 👉 Cette migration n'est plus un "create", c’est un ALTER si tu veux ajouter des colonnes
        Schema::table('deliveries', function (Blueprint $table) {
            // EXEMPLES : dé-commente ce dont tu as besoin

            // 1) Si tu veux relier directement au user livreur (en plus de delivery_agent_id)
            // $table->foreignUuid('livreur_id')->nullable()->constrained('users')->nullOnDelete();

            // 2) Si tu veux remplacer delivery_agent_id par livreur_id :
            // $table->dropConstrainedForeignId('delivery_agent_id');
            // $table->foreignUuid('livreur_id')->nullable()->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('deliveries', function (Blueprint $table) {
            // Revert si tu as ajouté/retiré des colonnes ci-dessus
            // $table->dropConstrainedForeignId('livreur_id');
            // $table->foreignUuid('delivery_agent_id')->nullable()->constrained('delivery_agents')->nullOnDelete();
        });
    }
};
