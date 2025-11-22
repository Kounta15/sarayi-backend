<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Payment extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

     protected $fillable = [
        'order_id',
        'mode',
        'provider',
        'montant',   // <= IMPORTANT
        'status',
        'reference',
        'transaction_id',
        'phone',
        'paid_at',
        'metadata',
    ];
    public const S_INITIATED = 'INITIATED';
    public const S_PENDING   = 'PENDING';
    public const S_PAID      = 'PAID';
    public const S_FAILED    = 'FAILED';
    public const S_CANCELED  = 'CANCELED';

    // Garde tes deux colonnes cohérentes

    
    public function setStatusAttribute($val) {
        $this->attributes['status'] = $val;
        $this->attributes['statut'] = $val;
    }




     // (Optionnel) Alias pratiques si tu veux continuer à manipuler "amount"
    public function getAmountAttribute()
    {
        return $this->montant;
    }
    public function setAmountAttribute($value)
    {
        $this->montant = $value;
    }
protected $casts = [
    'amount'   => 'decimal:2',
    'metadata' => 'array',
];

    protected static function booted()
    {
        static::creating(function (self $m) {
            if (empty($m->id)) $m->id = (string) Str::uuid();
        });
    }

    public function order() { return $this->belongsTo(Order::class);}
}
