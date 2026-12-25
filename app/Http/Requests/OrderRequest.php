<?php

namespace App\Http\Requests;

use App\Enums\OrderStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'quantity' => ['required', 'integer', 'min:1', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];

        // À la création : le produit est choisi (PAS le prix : il vient toujours de la base)
        if ($this->isMethod('POST')) {
            $rules['product_id'] = ['required', 'integer', 'exists:products,id'];
        }

        // À la modification : seul un admin peut envoyer un statut
        if ($this->isMethod('PUT') && $this->user()->isAdmin()) {
            $rules['status'] = ['required', Rule::enum(OrderStatus::class)];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'quantity' => 'quantité',
            'address' => 'adresse de livraison',
            'notes' => 'notes',
            'product_id' => 'produit',
            'status' => 'statut',
        ];
    }
}
