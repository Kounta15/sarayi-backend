<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // ou policy si besoin
    }

    public function rules(): array
    {
        $id = $this->route('category')?->id ?? $this->route('categorie')?->id;

        return [
            'libelle'     => ['required','string','max:120','unique:categories,libelle,' . $id],
            'description' => ['nullable','string'],
            'actif'       => ['sometimes','boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'libelle.required' => 'Le libellé est obligatoire.',
            'libelle.unique'   => 'Cette catégorie existe déjà.',
        ];
    }
}
