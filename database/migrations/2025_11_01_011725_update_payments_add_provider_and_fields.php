<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // Postgres : ajoute seulement si la colonne n'existe pas
        DB::statement("ALTER TABLE payments ADD COLUMN IF NOT EXISTS provider varchar(20)");
        DB::statement("ALTER TABLE payments ADD COLUMN IF NOT EXISTS amount numeric(12,2) DEFAULT 0");
        DB::statement("ALTER TABLE payments ADD COLUMN IF NOT EXISTS status varchar(20)");
        DB::statement("ALTER TABLE payments ADD COLUMN IF NOT EXISTS transaction_ref varchar(100)");
        DB::statement("ALTER TABLE payments ADD COLUMN IF NOT EXISTS metadata jsonb");              
    }

    public function down(): void
    {
        // On évite de drop en prod; ne rien faire ici ou bien :
        // DB::statement("ALTER TABLE payments DROP COLUMN IF EXISTS provider");
        // ...
    }
};
