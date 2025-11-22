<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductUpdateRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name'        => ['sometimes','required','string','max:190'],
            'libelle'     => ['nullable','string','max:190'],
            'price'       => ['sometimes','required','numeric','min:0'],
            'is_active'   => ['nullable','boolean'],
            'description' => ['nullable','string','max:2000'],
            'image'       => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ];
    }

    public function prepareForValidation(): void
    {
        if ($this->has('is_active')) {
            $this->merge(['is_active' => (bool) $this->boolean('is_active')]);
        }
    }
}
