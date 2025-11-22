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
    Schema::create('users', function (Blueprint $table) {
        // $table->id(); // ❌
        $table->uuid('id')->primary(); // ✅ UUID

        $table->string('name'); // ✅ Breeze utilise 'name'
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');

        // (facultatif si tu veux garder tes colonnes métier)
        $table->string('nom')->nullable();
        $table->string('prenom')->nullable();
        $table->string('telephone')->nullable();
        $table->string('role')->default('CLIENT');

        $table->rememberToken();
        $table->timestamps();
    });
}



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
