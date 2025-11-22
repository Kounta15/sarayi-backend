<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool { return true; } // à sécuriser plus tard (roles/permissions)

    public function rules(): array
    {
        return [
            'name'        => ['required','string','max:255'],
            'slug'        => ['required','string','max:255','unique:products,slug'],
            'description' => ['nullable','string'],
            'price'       => ['required','integer','min:0'],
            'image'       => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'is_active'   => ['sometimes','boolean'],
        ];
    }
}
