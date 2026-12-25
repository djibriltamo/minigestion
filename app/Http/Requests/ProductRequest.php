<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('manage-content') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:100'],
            'category' => ['required', Rule::in(array_keys(Product::CATEGORIES))],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'stock' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'], // '4096' Ko = 4 Mo
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nom',
            'brand' => 'marque',
            'category' => 'catégorie',
            'description' => 'description',
            'price' => 'prix',
            'stock' => 'stock',
            'image' => 'image',
        ];
    }

    public function messages(): array
    {
        return [
            'image.max' => "L'image ne doit pas dépasser 2 Mo.",
            'image.mimes' => "L'image doit être au format JPG, PNG ou WebP.",
            'category.in' => 'Veuillez choisir une catégorie valide.',
        ];
    }
}
