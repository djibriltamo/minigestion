<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Http\Requests\EmployeeRequest;
use App\Models\Employee;
use App\Models\Payment;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $period = Payment::normalizePeriod($request->query('period'));

        $employees = Employee::query()
            // on ne charge que le paiement de la période affichée
            ->with(['payments' => fn ($q) => $q->where('period', $period)])
            ->orderBy('created_at', 'DESC')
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
        $data = $request->safe()->except('contract');

        if ($request->hasFile('contract')) {
            $data['contract_path'] = $request->file('contract')->store('contracts', 'local');
        }

        Employee::create($data);

        return redirect()->route('employees.index')->with('success', 'Employé ajouté.');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(EmployeeRequest $request, Employee $employee)
    {
        $data = $request->safe()->except('contract');

        if ($request->hasFile('contract')) {
            if ($employee->contract_path) {
                Storage::disk('local')->delete($employee->contract_path);
            }
            $data['contract_path'] = $request->file('contract')->store('contracts', 'local');
        }

        $employee->update($data);

        return redirect()->route('employees.index')->with('success', 'Employé modifié.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->payments()->exists()) {
            return back()->with('error', 'Cet employé a un historique de paiements : désactivez-le plutôt que de le supprimer.');
        }

        if ($employee->contract_path) {
            Storage::disk('local')->delete($employee->contract_path);
        }

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employé supprimé.');
    }

    // Téléchargement : seul le routage protégé (admin) y mène
    public function contract(Employee $employee)
    {
        abort_unless(
            $employee->contract_path && Storage::disk('local')->exists($employee->contract_path),
            404
        );

        return Storage::disk('local')->download(
            $employee->contract_path,
            'contrat-' . Str::slug($employee->name) . '.pdf'
        );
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