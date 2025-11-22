<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class DeliveryAgent extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = ['nom','prenom','telephone','vehicule','zone','disponible'];

    protected $casts = [
        'disponible' => 'boolean',
    ];

    public function deliveries()
    {
        return $this->hasMany(Delivery::class, 'livreur_id');
    }
}
