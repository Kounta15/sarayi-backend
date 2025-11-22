<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // Définis le guard (laisse 'web' si tu n'es pas sûr)
            $guard = config('permission.defaults.guard', 'web');

            // Crée les rôles si absents
            foreach (['ADMIN','CASHIER','COOK','DELIVERY','CUSTOMER'] as $name) {
                Role::findOrCreate($name, $guard);
            }

            // Crée un admin par défaut si absent
            $admin = User::firstOrCreate(
                ['email' => 'admin@sarayi.sn'],
                ['name' => 'Admin Sarayi', 'password' => Hash::make('password')]
            );
            // Important: s'assurer que HasRoles utilise le même guard
            // (si tu as défini protected string $guard_name = 'web'; dans le modèle User, c’est parfait)
            $admin->assignRole('ADMIN');
              $perm = Permission::firstOrCreate(['name' => 'kitchen.access']);
             $role = Role::firstOrCreate(['name' => 'cuisinier']);
             $role->givePermissionTo($perm);

             // option : donner le droit à l’admin
            Role::findOrCreate('admin')->givePermissionTo($perm);

            // (Optionnel) Quelques comptes de démo
            $cashier = User::firstOrCreate(
                ['email' => 'cashier@sarayi.sn'],
                ['name' => 'Caissier', 'password' => Hash::make('password')]
            );
            $cashier->assignRole('CASHIER');

            $cook = User::firstOrCreate(
                ['email' => 'cook@sarayi.sn'],
                ['name' => 'Cuisinier', 'password' => Hash::make('password')]
            );
            $cook->assignRole('COOK');

            $delivery = User::firstOrCreate(
                ['email' => 'delivery@sarayi.sn'],
                ['name' => 'Livreur', 'password' => Hash::make('password')]
            );
            $delivery->assignRole('DELIVERY');

            $customer = User::firstOrCreate(
                ['email' => 'client@sarayi.sn'],
                ['name' => 'Client Démo', 'password' => Hash::make('password')]
            );
            $customer->assignRole('CUSTOMER');
        });
    }
}
