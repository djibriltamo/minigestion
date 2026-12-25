<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Http\Requests\EmployeeRequest;
use App\Models\Employee;
use App\Models\Payment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $period = Payment::normalizePeriod($request->query('period'));

        $employees = Employee::query()
            // on ne charge que le paiement de la période affichée
            ->with(['payments' => fn ($q) => $q->where('period', $period)])
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $totalSalaries = Employee::where('is_active', true)->sum('salary');
        $paidTotal = Payment::where('period', $period)
            ->where('status', PaymentStatus::Paid->value)
            ->sum('amount');

        return view('employees.index', compact('employees', 'period', 'totalSalaries', 'paidTotal'));
    }

    public function create()
    {
        return view('employees.create', ['employee' => new Employee(['is_active' => true])]);
    }

    public function store(EmployeeRequest $request)
    {
        Employee::create($request->validated());

        return redirect()->route('employees.index')->with('success', 'Employé ajouté(e).');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(EmployeeRequest $request, Employee $employee)
    {
        $employee->update($request->validated());

        return redirect()->route('employees.index')->with('success', 'Employé modifié(e).');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->payments()->exists()) {
            return back()->with('error', 'Cet employé a un historique de paiements : désactivez-le plutôt que de le supprimer.');
        }

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employé supprimé(e).');
    }

    public function exportPdf(Request $request)
    {
        $period = Payment::normalizePeriod($request->query('period'));

        $employees = Employee::query()
            ->with(['payments' => fn ($q) => $q->where('period', $period)])
            ->orderBy('name')
            ->get();

        $total = $employees->where('is_active', true)->sum('salary');

        return Pdf::loadView('employees.pdf', compact('employees', 'period', 'total'))
            ->setPaper('a4', 'landscape')
            ->download("employes-{$period}.pdf");
    }
}
