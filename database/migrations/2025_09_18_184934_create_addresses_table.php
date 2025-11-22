<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('addresses', function (Blueprint $t) {
            // ✅ UUID partout
            $t->uuid('id')->primary();
            $t->foreignUuid('user_id')->constrained('users')->cascadeOnDelete();

            $t->string('label')->default('Domicile');
            $t->string('line1');
            $t->string('line2')->nullable();
            $t->string('city');
            $t->string('postal_code', 20)->nullable();
            $t->string('country', 2)->default('SN');
            $t->decimal('lat', 10, 7)->nullable();
            $t->decimal('lng', 10, 7)->nullable();
            $t->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('addresses');
    }
};
