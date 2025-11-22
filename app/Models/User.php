<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasUuids, Notifiable, HasRoles;

    /**
     * IMPORTANT : on indique le guard Spatie utilisé pour les rôles/permissions
     * côté site (session).
     */
    protected string $guard_name = 'web';

    protected $fillable = [
        // FR
        'nom','prenom','email','password','telephone','adresse_defaut','role',
        // EN (compat)
        'name','phone','address',
    ];

    protected $hidden = ['password','remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'created_at'        => 'datetime',
        'updated_at'        => 'datetime',
    ];

    /* ------------------- Aliases / compat ------------------- */

    public function getNameAttribute(?string $value): string
    {
        if ($value) return $value;
        $p = trim((string) ($this->prenom ?? ''));
        $n = trim((string) ($this->nom ?? ''));
        return trim($p.' '.$n) ?: ($this->email ?? '');
    }

    public function setNameAttribute($value): void
    {
        $this->attributes['name'] = $value;
        if (empty($this->attributes['nom'])) {
            $this->attributes['nom'] = $value;
        }
    }

    public function getPhoneAttribute(): ?string   { return $this->telephone; }
    public function setPhoneAttribute($v): void    { $this->attributes['telephone'] = $v; }
    public function getAddressAttribute(): ?string { return $this->adresse_defaut; }
    public function setAddressAttribute($v): void  { $this->attributes['adresse_defaut'] = $v; }

    /* ------------------- Relations ------------------- */

    public function orders()
    {
        return $this->hasMany(\App\Models\Order::class, 'user_id');
    }

    public function deliveries()
    {
        return $this->hasMany(\App\Models\Delivery::class, 'livreur_id');
    }

    /* ------------------- Raccourcis rôle (compat colonne 'role') ------------------- */
    public function isAdmin(): bool   { return $this->role === 'ADMIN'   || $this->hasRole('admin'); }
    public function isClient(): bool  { return $this->role === 'CLIENT'  || $this->hasRole('client'); }
    public function isCourier(): bool { return $this->role === 'LIVREUR' || $this->hasRole('livreur'); }
}
