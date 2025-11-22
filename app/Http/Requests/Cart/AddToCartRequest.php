<?php
namespace App\Http\Requests\Cart;
use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool { return true; } // auth non requise pour créer un panier invité
    public function rules(): array {
        return [
            'product_id' => ['required','exists:products,id'],
            'qty'        => ['required','integer','min:1'],
            'addons'     => ['sometimes','array'], // ex: [{id:1,extra_cents:300}]
        ];
    }
}
