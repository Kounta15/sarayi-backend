<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up(): void
{
    Schema::table('orders', function (Blueprint $table) {
        $table->timestamp('prepared_at')->nullable()->after('status');
        $table->timestamp('ready_at')->nullable()->after('prepared_at');
        $table->boolean('assigned_to_delivery')->default(false)->after('ready_at');
    });
}

public function down(): void
{
    Schema::table('orders', function (Blueprint $table) {
        $table->dropColumn(['prepared_at','ready_at','assigned_to_delivery']);
    });
}

};
