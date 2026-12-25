@extends('layouts.app')
@section('title', 'Employés')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold">Employés et paie</h1>
        <p class="text-sm text-slate-500">{{ $employees->total() }} employé(s)</p>
    </div>

    <div class="flex gap-2">
        <a href="{{ route('employees.create') }}" class="btn-primary">+ Ajouter un employé</a>
        <a href="{{ route('employees.pdf', ['period' => $period]) }}" class="btn-secondary">⬇ Exporter en PDF</a>
    </div>
</div>

{{-- Choix de la période --}}
<form method="GET" action="{{ route('employees.index') }}" class="mb-6 flex items-end gap-3 rounded-xl bg-white p-4 shadow">
    <div>
        <label for="period" class="label">Période de paie</label>
        <input id="period" name="period" type="month" value="{{ $period }}" class="input" onchange="this.form.submit()">
    </div>
</form>

{{-- Résumé --}}
<div class="mb-6 grid gap-4 sm:grid-cols-3">
    <div class="rounded-xl bg-white p-4 shadow">
        <p class="text-xs uppercase text-slate-400">Masse salariale (actifs)</p>
        <p class="mt-1 text-xl font-bold">{{ number_format($totalSalaries, 2, ',', ' ') }} €</p>
    </div>
    <div class="rounded-xl bg-white p-4 shadow">
        <p class="text-xs uppercase text-slate-400">Déjà payé ({{ $period }})</p>
        <p class="mt-1 text-xl font-bold text-green-600">{{ number_format($paidTotal, 2, ',', ' ') }} €</p>
    </div>
    <div class="rounded-xl bg-white p-4 shadow">
        <p class="text-xs uppercase text-slate-400">Reste à payer</p>
        <p class="mt-1 text-xl font-bold text-amber-600">{{ number_format(max($totalSalaries - $paidTotal, 0), 2, ',', ' ') }} €</p>
    </div>
</div>

{{-- Formulaire du paiement groupé : vide, les cases et boutons s'y rattachent avec l'attribut form="bulk" --}}
<form id="bulk" method="POST" action="{{ route('payments.bulk') }}">
    @csrf
    <input type="hidden" name="period" value="{{ $period }}">
</form>

<div class="mb-4 flex flex-wrap gap-3">
    <button type="submit" form="bulk" name="mode" value="selected" class="btn-primary">Payer la sélection</button>
    <button type="submit" form="bulk" name="mode" value="all" class="btn-secondary"
            onclick="return confirm('Payer tous les employés actifs non encore payés pour {{ $period }} ?')">
        Payer tous les impayés
    </button>
</div>

<div class="overflow-hidden rounded-xl bg-white shadow">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-4 py-3"><input type="checkbox" id="check-all" class="rounded border-slate-300"></th>
                <th class="px-4 py-3">Employé</th>
                <th class="px-4 py-3">Poste</th>
                <th class="px-4 py-3">Salaire</th>
                <th class="px-4 py-3">Paie {{ $period }}</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($employees as $employee)
                @php($payment = $employee->payments->first())
                @php($paid = $payment?->status === \App\Enums\PaymentStatus::Paid)
                <tr class="hover:bg-slate-50 {{ $employee->is_active ? '' : 'opacity-60' }}">
                    <td class="px-4 py-3">
                        <input type="checkbox" name="employees[]" value="{{ $employee->id }}" form="bulk"
                               class="row-check rounded border-slate-300" @disabled(! $employee->is_active || $paid)>
                    </td>
                    <td class="px-4 py-3">
                        <p class="font-medium">{{ $employee->name }}
                            @unless ($employee->is_active)<span class="text-xs text-slate-400">(inactif)</span>@endunless
                        </p>
                        <p class="text-xs text-slate-400">{{ $employee->email }}</p>
                        @if ($employee->contract_path)
                            <a href="{{ route('employees.contract', $employee) }}" class="text-xs text-indigo-600 hover:underline">📄 Contrat PDF</a>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ \App\Models\Employee::POSITIONS[$employee->position] ?? $employee->position }}</td>
                    <td class="px-4 py-3 font-medium">{{ number_format($employee->salary, 2, ',', ' ') }} €</td>
                    <td class="px-4 py-3">
                        @if ($payment)
                            <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $payment->status->badgeClasses() }}"
                                  @if ($payment->failure_reason) title="{{ $payment->failure_reason }}" @endif>
                                {{ $payment->status->label() }}
                            </span>
                        @else
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">Non payé</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-2">
                            @if ($employee->is_active && ! $paid)
                                <form method="POST" action="{{ route('employees.pay', $employee) }}"
                                      onsubmit="return confirm('Lancer le paiement de ce salaire ?')">
                                    @csrf
                                    <input type="hidden" name="period" value="{{ $period }}">
                                    <button type="submit" class="btn-primary !px-3 !py-1.5 text-xs">
                                        {{ $payment?->status === \App\Enums\PaymentStatus::Failed ? 'Réessayer' : 'Payer' }}
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('employees.edit', $employee) }}" class="btn-edit">Modifier</a>

                            <form method="POST" action="{{ route('employees.destroy', $employee) }}"
                                  onsubmit="return confirm('Supprimer cet employé ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-10 text-center text-slate-400">Aucun employé.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $employees->links() }}</div>
@endsection

@push('scripts')
<script>
    // Case "tout sélectionner" (ignore les cases désactivées)
    document.getElementById('check-all').addEventListener('change', (e) => {
        document.querySelectorAll('.row-check:not(:disabled)').forEach((box) => box.checked = e.target.checked);
    });
</script>
@endpush
