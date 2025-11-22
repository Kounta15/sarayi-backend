<?php
// database/migrations/2025_10_30_000000_add_fr_columns_to_users.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::table('users', function (Blueprint $t) {
      if (!Schema::hasColumn('users','nom'))            $t->string('nom')->nullable();
      if (!Schema::hasColumn('users','prenom'))         $t->string('prenom')->nullable();
      if (!Schema::hasColumn('users','telephone'))      $t->string('telephone',60)->nullable();
      if (!Schema::hasColumn('users','adresse_defaut')) $t->string('adresse_defaut')->nullable();
      if (!Schema::hasColumn('users','role'))           $t->string('role',20)->nullable()->default('CLIENT');
    });
  }
  public function down(): void {
    Schema::table('users', function (Blueprint $t) {
      // retire-les si tu veux
      if (Schema::hasColumn('users','nom'))            $t->dropColumn('nom');
      if (Schema::hasColumn('users','prenom'))         $t->dropColumn('prenom');
      if (Schema::hasColumn('users','telephone'))      $t->dropColumn('telephone');
      if (Schema::hasColumn('users','adresse_defaut')) $t->dropColumn('adresse_defaut');
      if (Schema::hasColumn('users','role'))           $t->dropColumn('role');
    });
  }
};
