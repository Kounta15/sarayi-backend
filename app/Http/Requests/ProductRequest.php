<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'categorie_id' => ['required','uuid','exists:categories,id'],
            'libelle'      => ['required','string','max:150'],
            'prix'         => ['required','numeric','min:0'],
            'actif'        => ['sometimes','boolean'],
            // Upload image optionnel
            'image'        => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'categorie_id.required' => 'La catégorie est obligatoire.',
            'categorie_id.exists'   => 'Catégorie invalide.',
            'libelle.required'      => 'Le libellé est obligatoire.',
            'prix.required'         => 'Le prix est obligatoire.',
        ];
    }
}
