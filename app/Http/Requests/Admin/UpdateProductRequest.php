<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'        => ['required','string','max:255'],
            'slug'        => ['required','string','max:255', Rule::unique('products','slug')->ignore($this->route('product'))],
            'description' => ['nullable','string'],
            'price'       => ['required','integer','min:0'],
            'image'       => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'is_active'   => ['sometimes','boolean'],
        ];
    }
}
