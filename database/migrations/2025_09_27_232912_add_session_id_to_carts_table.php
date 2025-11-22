<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            // Pour Postgres: vraie colonne UUID
            if (Schema::hasColumn('carts', 'session_id') === false) {
                $table->uuid('session_id')->nullable()->unique()->after('user_id');
                $table->index(['user_id']); // utile pour les lookups
            }
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            if (Schema::hasColumn('carts', 'session_id')) {
                $table->dropUnique(['session_id']);
                $table->dropColumn('session_id');
            }
        });
    }
};
