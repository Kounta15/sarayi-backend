<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // status
        if (!Schema::hasColumn('orders', 'status')) {
            Schema::table('orders', function (Blueprint $t) {
                $t->string('status')->default('recue')->index();
            });
        }

        // prepared_at
        if (!Schema::hasColumn('orders', 'prepared_at')) {
            Schema::table('orders', function (Blueprint $t) {
                $t->timestamp('prepared_at')->nullable();
            });
        }

        // ready_at
        if (!Schema::hasColumn('orders', 'ready_at')) {
            Schema::table('orders', function (Blueprint $t) {
                $t->timestamp('ready_at')->nullable();
            });
        }

        // kitchen_notes
        if (!Schema::hasColumn('orders', 'kitchen_notes')) {
            Schema::table('orders', function (Blueprint $t) {
                $t->text('kitchen_notes')->nullable();
            });
        }
    }

    public function down(): void
    {
        // On ne supprime que ce qui existe
        if (Schema::hasColumn('orders', 'kitchen_notes')) {
            Schema::table('orders', function (Blueprint $t) {
                $t->dropColumn('kitchen_notes');
            });
        }
        if (Schema::hasColumn('orders', 'ready_at')) {
            Schema::table('orders', function (Blueprint $t) {
                $t->dropColumn('ready_at');
            });
        }
        if (Schema::hasColumn('orders', 'prepared_at')) {
            Schema::table('orders', function (Blueprint $t) {
                $t->dropColumn('prepared_at');
            });
        }
        // ⚠️ Ne pas drop 'status' si elle existait déjà avant ton ajout
        // Mais si tu veux la retirer uniquement si c'est toi qui l'avais créée :
        // if (Schema::hasColumn('orders', 'status')) { ... }
    }
};
