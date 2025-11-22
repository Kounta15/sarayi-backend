<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        // 1) Ajouter les colonnes manquantes
        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'name')) {
                $table->string('name', 190)->nullable()->after('slug');
            }
            if (!Schema::hasColumn('categories', 'libelle')) {
                $table->string('libelle', 190)->nullable()->after('name');
            }
        });

        // 2) Backfill name/libelle à partir de ce qu’on a (slug, ancien champ…)
        // On essaie d’être robustes : si libelle existe déjà on le copie vers name, sinon on part de name→libelle,
        // sinon on dérive depuis slug.
        DB::table('categories')->orderBy('id')->chunkById(200, function ($rows) {
            foreach ($rows as $r) {
                $name    = $r->name    ?? null;
                $libelle = $r->libelle ?? null;

                if (!$name && $libelle)   $name = $libelle;
                if (!$libelle && $name)    $libelle = $name;
                if (!$name && !$libelle) {
                    // fallback depuis slug ou id
                    $base = $r->slug ?? ('cat-'.$r->id);
                    $name = ucwords(str_replace('-', ' ', (string)$base));
                    $libelle = $name;
                }

                DB::table('categories')->where('id', $r->id)->update([
                    'name'    => $name,
                    'libelle' => $libelle,
                ]);
            }
        });

        // 3) Rendre non NULL après backfill
        Schema::table('categories', function (Blueprint $table) {
            $table->string('name', 190)->nullable(false)->change();
            $table->string('libelle', 190)->nullable(false)->change();
        });
    }

    public function down(): void
    {
        // On ne drop pas ces colonnes pour éviter de perdre des données.
        // Si tu veux revert, dé-commente :
        /*
        Schema::table('categories', function (Blueprint $table) {
            if (Schema::hasColumn('categories', 'libelle')) $table->dropColumn('libelle');
            if (Schema::hasColumn('categories', 'name'))    $table->dropColumn('name');
        });
        */
    }
};
