<?php

namespace App\Jobs;

use App\Models\Employee;
use App\Models\User;
use App\Services\SalaryPaymentService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use App\Enums\PaymentStatus;
use App\Notifications\SalaryPaymentFailed;
use Throwable;

class ProcessSalaryPayment implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;    // 3 tentatives maximum en cas d'erreur inattendue
    public int $backoff = 5;  // 5 secondes d'attente entre deux tentatives

    // On passe des identifiants (pas des objets) : le job est stocké en base et lu plus tard
    public function __construct(
        public int $employeeId,
        public string $period,
        public ?int $paidBy = null,
    ) {
    }

    public function handle(SalaryPaymentService $payments): void
    {
        $employee = Employee::find($this->employeeId);

        if (! $employee || ! $employee->is_active) {
            return; // supprimé ou désactivé entre-temps
        }

        $user = $this->paidBy ? User::find($this->paidBy) : null;
        $payment = $payments->pay($employee, $this->period, $user);

        if ($payment->status === PaymentStatus::Failed && $user) {
            $user->notify(new SalaryPaymentFailed($payment));
        }
    }

    // Appelée quand toutes les tentatives ont échoué
    public function failed(Throwable $e): void
    {
        Log::error("Paiement impossible pour l'employé {$this->employeeId} ({$this->period}) : {$e->getMessage()}");
    }
}
