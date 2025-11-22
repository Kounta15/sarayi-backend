<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
    if (!Schema::hasColumn('orders', 'assigned_delivery')) {
        $table->boolean('assigned_delivery')->default(false)->after('status');
    }
    if (!Schema::hasColumn('orders', 'delivery_person_id')) {
        // Colonne UUID + contrainte FK vers users(id) UUID
        $table->uuid('delivery_person_id')->nullable()->after('assigned_delivery');
        $table->foreign('delivery_person_id')
              ->references('id')->on('users')
              ->nullOnDelete();
    }
});

    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'delivery_person_id')) {
                $table->dropConstrainedForeignId('delivery_person_id');
            }
            if (Schema::hasColumn('orders', 'assigned_delivery')) {
                $table->dropColumn('assigned_delivery');
            }
        });
    }
};
