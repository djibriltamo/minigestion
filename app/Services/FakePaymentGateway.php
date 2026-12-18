<?php

namespace App\Services;

use App\Models\Employee;
use Illuminate\Support\Str;
use Override;

class FakePaymentGateway implements PaymentGateway
{
    #[Override]
    public function charge(Employee $employee, float $amount): array
    {
        if(blank($employee->payment_account))
        {
            return ['ok' => false, 'reference' => null, 'error' => 'Aucun compte de paiement renseigné.'];
        }

        return ['ok' => true, 'reference' => 'PAY-' . Str::upper(Str::random(10)), 'error' => null];
    }
}