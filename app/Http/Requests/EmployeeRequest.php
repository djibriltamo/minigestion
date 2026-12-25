<?php

namespace App\Http\Requests;

use App\Models\Employee;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Override;

class EmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // protégé par le middleware "role" sur les routes
    }

    #[Override]
    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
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
            'email' => ['required', 'email', 'max:255',
                        Rule::unique('employees', 'email')->ignore($this->route('employee')),
                        ],
            'position' => ['required', Rule::in(array_keys(Employee::POSITIONS))],
            'salary' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'payment_account' => ['nullable', 'string', 'max:100'],
            'is_active' => ['boolean'],
            'contract' => ['nullable', 'file', 'mimes:pdf', 'max:4096'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nom',
            'position' => 'poste',
            'salary' => 'salaire',
            'payment_account' => 'compte de paiement',
            'contract' => 'contrat',
        ];
    }

}
