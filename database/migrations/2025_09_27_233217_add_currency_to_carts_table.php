<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            // Code ISO (XOF, EUR, etc.) – 3 à 10 chars pour être large
            if (!Schema::hasColumn('carts', 'currency')) {
                $table->string('currency', 10)->default('XOF')->after('session_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {
            if (Schema::hasColumn('carts', 'currency')) {
                $table->dropColumn('currency');
            }
        });
    }
};
