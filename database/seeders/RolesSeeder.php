<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        // Créer les rôles nécessaires
        foreach (['ADMIN','CASHIER','COOK','DELIVERY','CUSTOMER'] as $r) {
            Role::firstOrCreate(['name' => $r]);
        }

        // Créer un compte admin par défaut
        $admin = User::firstOrCreate(
            ['email' => 'admin@sarayi.sn'],
            ['name' => 'Admin Sarayi', 'password' => Hash::make('password')]
        );
        $admin->assignRole('ADMIN');
    }
}
