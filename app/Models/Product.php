<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;   // ✅ AJOUTER CET IMPORT
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'name','libelle','slug',
        'price','prix',
        'is_active','actif',
        'image_url','image_path',
        'description','category_id',
    ];

    protected $casts = [
        'is_active' => 'bool',
        'actif'     => 'bool',
        'price'     => 'float',
        'prix'      => 'float',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function scopeActive($q)
    {
        return $q->where(fn($q) => $q->where('is_active', true)->orWhere('actif', true));
    }

    public function scopeInCategorySlug($q, string $slug)
    {
        return $q->whereHas('category', fn($c) => $c->where('slug', $slug));
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function (self $m) {
            if (empty($m->id)) $m->id = (string) Str::uuid();
        });

        static::saving(function (self $m) {
            if (empty($m->name) && !empty($m->libelle))   $m->name = $m->libelle;
            if (empty($m->libelle) && !empty($m->name))   $m->libelle = $m->name;

            if (is_null($m->price) && !is_null($m->prix)) $m->price = (float) $m->prix;
            if (is_null($m->prix)  && !is_null($m->price)) $m->prix  = (float) $m->price;

            if (is_null($m->is_active) && !is_null($m->actif)) $m->is_active = (bool) $m->actif;
            if (is_null($m->actif)     && !is_null($m->is_active)) $m->actif = (bool) $m->is_active;

            if (empty($m->image_url)  && !empty($m->image_path)) $m->image_url  = $m->image_path;
            if (empty($m->image_path) && !empty($m->image_url))  $m->image_path = $m->image_url;

            if (empty($m->slug) && ($m->name || $m->libelle)) {
                $m->slug = Str::slug($m->name ?? $m->libelle);
            }
        });
    }

    public function getDisplayImageAttribute(): ?string
    {
        return $this->image_path ? \Storage::url($this->image_path) : null;
    }

    public function getDisplayPriceAttribute(): float
    {
        return $this->price ?? $this->prix ?? 0.0;
    }

    // ⚠️ Si ta table 'products' contient une colonne 'stock', RENOMME la relation (ex: inventory()).
    public function stock(): HasOne
    {
        return $this->hasOne(Stock::class)->withDefault([
            'quantity' => 0,
        ]);
    }
}
