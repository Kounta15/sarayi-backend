<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class OrderItem extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'order_id','product_id','name','price','quantity','total','image',
    ];

    protected static function booted()
    {
        static::creating(function (self $m) {
            if (empty($m->id)) $m->id = (string) Str::uuid();
        });
    }

    public function product()
    {
        return $this->belongsTo(\App\Models\Product::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
