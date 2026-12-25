<?php

namespace App\Services;

use App\Models\Employee;

interface PaymentGateway
{
    /** @return array{ok: bool, reference: ?string, error: ?string} */
    public function charge(Employee $employee, float $amount): array;
}
