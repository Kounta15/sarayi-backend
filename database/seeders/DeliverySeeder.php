<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DeliveryAgent;

class DeliverySeeder extends Seeder
{
    public function run(): void
    {
        DeliveryAgent::firstOrCreate(['phone'=>'+221700000001'],[
            'name'=>'Livreur 1','vehicle'=>'moto','is_active'=>true,
        ]);

        DeliveryAgent::firstOrCreate(['phone'=>'+221700000002'],[
            'name'=>'Livreur 2','vehicle'=>'moto','is_active'=>true,
        ]);
    }
}
