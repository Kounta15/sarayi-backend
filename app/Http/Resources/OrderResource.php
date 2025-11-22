<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray($request)
    {
        $items = $this->whenLoaded('items', function(){
            return $this->items->map(function($it){
                return [
                    'id'           => $it->id,
                    'product_id'   => $it->product_id,
                    'name'         => $it->name,
                    'price'        => isset($it->price_cents) ? (int) round($it->price_cents / 100) : null,
                    'price_cents'  => $it->price_cents,
                    'currency'     => $it->currency,
                    'qty'          => $it->qty,
                    'total'        => isset($it->total_cents) ? (int) round($it->total_cents / 100) : null,
                    'total_cents'  => $it->total_cents,
                ];
            });
        });

        return [
            'id'           => $this->id,
            'number'       => $this->number,
            'status'       => $this->status,
            'currency'     => $this->currency,
            'total'        => isset($this->total_cents) ? (int) round($this->total_cents / 100) : null,
            'total_cents'  => $this->total_cents,
            'payment_method'=> $this->payment_method,
            'user_id'      => $this->user_id,
            'items'        => $items,
            'created_at'   => optional($this->created_at)->toISOString(),
            'updated_at'   => optional($this->updated_at)->toISOString(),
        ];
    }
}
