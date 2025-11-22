<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('orders', 'assigned_to_delivery')) {
            Schema::table('orders', function (Blueprint $t) {
                $t->boolean('assigned_to_delivery')->default(false)->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('orders', 'assigned_to_delivery')) {
            Schema::table('orders', function (Blueprint $t) {
                $t->dropColumn('assigned_to_delivery');
            });
        }
    }
};
