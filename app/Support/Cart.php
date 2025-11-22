<?php

// app/Support/Cart.php
namespace App\Support;

use App\Models\Product;
use Illuminate\Support\Arr;

class Cart
{
    const KEY = 'cart.items';

    public static function items(): array {
        return session(self::KEY, []);
    }

    public static function add(Product $p, int $qty = 1, array $options = []): void {
        $items = self::items();
        $key = $p->id . ':' . md5(json_encode($options));
        if (!isset($items[$key])) {
            $items[$key] = [
                'product_id'   => $p->id,
                'name'         => $p->name ?? $p->libelle,
                'price'        => (int)($p->price ?? $p->prix ?? 0),
                'quantity'     => 0,
                'options'      => $options,
                'image_url'    => $p->image_url ?? null,
            ];
        }
        $items[$key]['quantity'] += $qty;
        session([self::KEY => $items]);
    }

    public static function update(string $key, int $qty): void {
        $items = self::items();
        if (isset($items[$key])) {
            $items[$key]['quantity'] = max(1, $qty);
            session([self::KEY => $items]);
        }
    }

    public static function remove(string $key): void {
        $items = self::items();
        Arr::forget($items, $key);
        session([self::KEY => $items]);
    }

    public static function clear(): void { session()->forget(self::KEY); }

    public static function totals(): array {
        $items = self::items();
        $subtotal = 0; $count = 0;
        foreach ($items as $k => $it) {
            $line = $it['price'] * $it['quantity'];
            $items[$k]['line_total'] = $line;
            $subtotal += $line;
            $count   += $it['quantity'];
        }
        $delivery = $subtotal > 10000 ? 0 : 500; // règle simple
        $total = $subtotal + $delivery;
        return compact('items','count','subtotal','delivery','total');
    }
}

