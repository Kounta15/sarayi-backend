<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('payments', function (Blueprint $t) {
            if (!Schema::hasColumn('payments','mode'))       $t->string('mode',20)->nullable();
            if (!Schema::hasColumn('payments','provider'))   $t->string('provider',20)->nullable();
            if (!Schema::hasColumn('payments','amount'))     $t->decimal('amount',12,2)->nullable();
            if (!Schema::hasColumn('payments','status'))     $t->string('status',20)->nullable();

            // Compat FR rencontrées dans tes logs
            if (!Schema::hasColumn('payments','montant'))    $t->decimal('montant',12,2)->nullable();
            if (!Schema::hasColumn('payments','statut'))     $t->string('statut',20)->nullable();

            if (!Schema::hasColumn('payments','reference'))  $t->string('reference',50)->nullable();
            if (!Schema::hasColumn('payments','external_id'))$t->string('external_id',100)->nullable();
        });
    }
    public function down(): void { /* rien */ }
};
