<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Jobs\ProcessSalaryPayment;
use App\Models\Employee;
use App\Models\Payment;
use App\Services\SalaryPaymentService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['employee', 'payer'])->latest()->paginate(10);

        return view('payments.index', compact('payments'));
    }

    // Bouton « Payer » : exécution immédiate, dans la requête
    public function pay(Request $request, Employee $employee, SalaryPaymentService $payments)
    {
        $period = Payment::normalizePeriod($request->input('period'));

        if (! $employee->is_active) {
            return back()->with('error', "{$employee->name} est désactivé : paiement impossible.");
        }

        $alreadyPaid = Payment::where('employee_id', $employee->id)
            ->where('period', $period)
            ->where('status', PaymentStatus::Paid->value)
            ->exists();

        if ($alreadyPaid) {
            return back()->with('error', "{$employee->name} est déjà payé pour {$period}.");
        }

        $payment = $payments->pay($employee, $period, $request->user());

        if ($payment->status === PaymentStatus::Paid) {
            return back()->with('success', "Salaire de {$employee->name} payé ({$payment->reference}).");
        }

        return back()->with('error', "Paiement échoué pour {$employee->name} : {$payment->failure_reason}");
    }

    // Paiement groupé : un Job par employé, traité en arrière-plan
    public function bulk(Request $request)
    {
        $data = $request->validate([
            'mode' => ['required', Rule::in(['selected', 'all'])],
            'employees' => ['nullable', 'array'],
            'employees.*' => ['integer', 'exists:employees,id'],
        ]);

        $period = Payment::normalizePeriod($request->input('period'));

        // Seulement les employés actifs et pas encore payés pour cette période
        $query = Employee::query()
            ->where('is_active', true)
            ->whereDoesntHave('payments', fn ($q) => $q
                ->where('period', $period)
                ->where('status', PaymentStatus::Paid->value));

        if ($data['mode'] === 'selected') {
            $ids = $data['employees'] ?? [];

            if ($ids === []) {
                return back()->with('error', 'Sélectionnez au moins un employé.');
            }

            $query->whereIn('id', $ids);
        }

        $employees = $query->get();

        if ($employees->isEmpty()) {
            return back()->with('error', 'Aucun employé à payer pour cette période.');
        }

        foreach ($employees as $employee) {
            ProcessSalaryPayment::dispatch($employee->id, $period, $request->user()->id);
        }

        return back()->with('success', "{$employees->count()} paiement(s) mis en file d'attente. Ils seront traités par le worker.");
    }
}
