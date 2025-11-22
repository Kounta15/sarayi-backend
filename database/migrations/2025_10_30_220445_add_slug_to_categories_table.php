<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('categories', 'slug')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->string('slug', 190)->nullable()->unique()->after('id');
            });

            // Backfill slug à partir de name/libelle
            DB::table('categories')->orderBy('id')->chunkById(100, function ($rows) {
                foreach ($rows as $r) {
                    $base = Str::slug($r->name ?? $r->libelle ?? ('cat-'.$r->id));
                    $slug = $base;
                    $i = 1;
                    // assurer l’unicité
                    while (DB::table('categories')->where('slug',$slug)->where('id','!=',$r->id)->exists()) {
                        $slug = $base.'-'.$i++;
                    }
                    DB::table('categories')->where('id',$r->id)->update(['slug'=>$slug]);
                }
            });

            // rendre non null si tu veux
            Schema::table('categories', function (Blueprint $table) {
                $table->string('slug', 190)->nullable(false)->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('categories', 'slug')) {
            Schema::table('categories', function (Blueprint $table) {
                $table->dropUnique(['slug']);
                $table->dropColumn('slug');
            });
        }
    }
};
