<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Cart extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType   = 'string';

    protected $fillable = [
        'id',
        'user_id',
        'status',   // OPEN
        'currency', // XOF
        'total',    // decimal
    ];

    protected $casts = ['total' => 'float'];

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $m) {
            if (empty($m->id))  $m->id = (string) Str::uuid();
            if (empty($m->status))   $m->status = 'OPEN';
            if (empty($m->currency)) $m->currency = 'XOF';
            if ($m->total === null)  $m->total = 0;
        });
    }

    public function items() { return $this->hasMany(CartItem::class); }
    public function user()  { return $this->belongsTo(User::class); }
}
