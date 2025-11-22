<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';

    // 👉 id = UUID (pas auto-incrément)
    public $incrementing = false;
    protected $keyType = 'string';

    // On génère l'UUID automatiquement avant insert
    protected static function booted()
    {
        static::creating(function (self $order) {
            if (empty($order->id)) {
                $order->id = (string) Str::uuid();
            }
        });
    }

    protected $fillable = [
        'code','user_id','name','email','phone','address_line','city','notes',
        'currency','subtotal','tax','discount','total',
        'status','payment_method','payment_status',
    ];

    // Statuts possibles
    public const S_PENDING   = 'PENDING';
    public const S_CONFIRMED = 'CONFIRMED';
    public const S_PREP      = 'IN_PREPARATION';
    public const S_READY     = 'READY';
    public const S_ASSIGNED  = 'ASSIGNED';
    public const S_DELIVERED = 'DELIVERED';
    public const S_CANCELLED = 'CANCELLED';

    public const PS_UNPAID   = 'UNPAID';
    public const PS_PAID     = 'PAID';
    public const PS_REFUNDED = 'REFUNDED';

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, [self::S_PENDING, self::S_CONFIRMED, self::S_PREP], true);
    }

    public function markPaid(): void
    {
        $this->update(['payment_status' => self::PS_PAID]);
        if ($this->payment) {
            $this->payment->update(['statut' => 'PAYE', 'status' => 'PAID']);
        }
    }
}
