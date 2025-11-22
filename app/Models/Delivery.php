<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Delivery extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'order_id','livreur_id','statut',
        'date_affect','date_depart','date_arrivee',
        'preuve_url','motif_echec'
    ];

    protected $casts = [
        'date_affect'  => 'datetime',
        'date_depart'  => 'datetime',
        'date_arrivee' => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function courier()
    {
        return $this->belongsTo(User::class, 'livreur_id');
    }
}
