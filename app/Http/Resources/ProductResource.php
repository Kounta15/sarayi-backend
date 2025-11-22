<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray($request): array
    {
        return [
            // Identifiant string pour le front (UUID si tu en as un)
            'id' => (string) ($this->uuid ?? $this->id),

            // ⚠️ Identifiant ENTIER de la table products
            // C'est celui que Flutter enverra dans product_id à /orders/place
            'product_id' => $this->id,

            'name'        => $this->name,
            'price'       => $this->price,
            'image'       => $this->image,        // ex: "products/coca-cola.jpg"
            'description' => $this->description,
        ];
    }
}
