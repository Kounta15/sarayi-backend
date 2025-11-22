<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1) Drop pivots s'ils existent (on garde roles/permissions)
        Schema::disableForeignKeyConstraints();
        if (Schema::hasTable('model_has_permissions')) {
            Schema::drop('model_has_permissions');
        }
        if (Schema::hasTable('model_has_roles')) {
            Schema::drop('model_has_roles');
        }
        if (Schema::hasTable('role_has_permissions')) {
            Schema::drop('role_has_permissions');
        }
        Schema::enableForeignKeyConstraints();

        // 2) Recréer avec UUID pour model_id

        // role_has_permissions
        Schema::create('role_has_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('role_id');

            $table->foreign('permission_id')->references('id')->on('permissions')->onDelete('cascade');
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');

            $table->primary(['permission_id', 'role_id'], 'role_has_permissions_pkey');
        });

        // model_has_permissions (uuidMorphs)
        Schema::create('model_has_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('permission_id');

            // IMPORTANT: uuidMorphs => model_type + model_id::uuid
            $table->uuidMorphs('model');

            $table->foreign('permission_id')->references('id')->on('permissions')->onDelete('cascade');

            $table->primary(['permission_id', 'model_id', 'model_type'], 'model_has_permissions_pkey');
        });

        // model_has_roles (uuidMorphs)
        Schema::create('model_has_roles', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id');

            // IMPORTANT: uuidMorphs => model_type + model_id::uuid
            $table->uuidMorphs('model');

            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');

            $table->primary(['role_id', 'model_id', 'model_type'], 'model_has_roles_pkey');
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('model_has_permissions');
        Schema::dropIfExists('model_has_roles');
        Schema::dropIfExists('role_has_permissions');
        Schema::enableForeignKeyConstraints();
    }
};
