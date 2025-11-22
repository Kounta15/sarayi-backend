<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Stock extends Model
{
    
    use HasUuids;

    protected $table = 'stocks';

    // ⬇️ on autorise product_id + champs utiles
    protected $fillable = [
        'product_id',
        'quantite',
        'seuil_alerte',
        'maj_at',
    ];

    protected $casts = [
        'quantite'     => 'integer',
        'seuil_alerte' => 'integer',
        'maj_at'       => 'datetime',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

}
