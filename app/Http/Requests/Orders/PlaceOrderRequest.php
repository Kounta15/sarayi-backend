<?php
namespace App\Http\Requests\Orders;
use Illuminate\Foundation\Http\FormRequest;

class PlaceOrderRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->hasAnyRole(['CLIENT','ADMIN','MANAGER']) ?? true; }
    public function rules(): array {
        return [
            'cart_id'    => ['required','exists:carts,id'],
            'address_id' => ['nullable','exists:addresses,id'],
            'notes'      => ['nullable','string','max:500']
        ];
    }
}
