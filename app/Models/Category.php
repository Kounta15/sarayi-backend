<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Category extends Model
{
    use HasFactory;

    public $incrementing = false;   // ← UUID
    protected $keyType   = 'string';// ← UUID

   protected $fillable = ['name','libelle','slug','image_path'];

    protected static function boot()
    {
        parent::boot();

        // Générer l'UUID si manquant
        static::creating(function ($m) {
            if (empty($m->id)) {
                $m->id = (string) Str::uuid();
            }
        });

        // Harmoniser name/libelle + slug auto
        static::saving(function ($m) {
            if (empty($m->libelle) && !empty($m->name))   $m->libelle = $m->name;
            if (empty($m->name)    && !empty($m->libelle)) $m->name    = $m->libelle;
            if (empty($m->slug) && ($m->name || $m->libelle)) {
                $m->slug = Str::slug($m->name ?? $m->libelle);
            }
        });
    }

    public function products()
    {
        return $this->hasMany(\App\Models\Product::class);
    }
    public function getDisplayImageAttribute(): ?string
   {
    return $this->image_path ?: null;
   }

}
