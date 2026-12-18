<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Models\Employee;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class SalaryPaymentService
{
    // Laravel injecte automatiquement la passerelle (voir AppServiceProvider)
    public function __construct(private PaymentGateway $gateway)
    {
    }

    public function pay(Employee $employee, string $period, ?User $by = null): Payment
    {
        return DB::transaction(function () use ($employee, $period, $by) {
            $payment = Payment::lockForUpdate()->firstOrNew([
                'employee_id' => $employee->id,
                'period' => $period,
            ]);

            // Idempotence : déjà payé = on ne refait rien (un job peut s'exécuter deux fois)
            if ($payment->status === PaymentStatus::Paid) {
                return $payment;
            }

            $payment->amount = $employee->salary; // le salaire fixé de l'employé
            $payment->paid_by = $by?->id;

            $result = $this->gateway->charge($employee, (float) $employee->salary);

            if ($result['ok']) {
                $payment->status = PaymentStatus::Paid;
                $payment->reference = $result['reference'];
                $payment->failure_reason = null;
                $payment->paid_at = now();
            } else {
                $payment->status = PaymentStatus::Failed;
                $payment->failure_reason = $result['error'];
            }

            $payment->save();

            return $payment;
        });
    }
}
