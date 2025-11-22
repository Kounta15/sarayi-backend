<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // PostgreSQL : rendre nullable
        DB::statement('ALTER TABLE products ALTER COLUMN category_id DROP NOT NULL');
    }

    public function down(): void
    {
        // Revenir en NOT NULL si tu veux (échouera si des lignes ont NULL)
        // DB::statement('ALTER TABLE products ALTER COLUMN category_id SET NOT NULL');
    }
};
