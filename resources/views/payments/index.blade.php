@extends('layouts.app')
@section('title', 'Paiements')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">Historique des paiements</h1>
    <p class="text-sm text-slate-500">{{ $payments->total() }} paiement(s)</p>
</div>

<div class="overflow-x-auto rounded-xl bg-white shadow">
    <table class="w-full min-w-[48rem] divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-4 py-3">Employé</th>
                <th class="px-4 py-3">Période</th>
                <th class="px-4 py-3">Montant</th>
                <th class="px-4 py-3">Statut</th>
                <th class="px-4 py-3">Référence / motif</th>
                <th class="px-4 py-3">Payé par</th>
                <th class="px-4 py-3">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($payments as $payment)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium">{{ $payment->employee->name }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $payment->period }}</td>
                    <td class="px-4 py-3 font-medium">{{ number_format($payment->amount, 2, ',', ' ') }} €</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $payment->status->badgeClasses() }}">
                            {{ $payment->status->label() }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ $payment->reference ?? $payment->failure_reason }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $payment->payer?->name ?? '—' }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ ($payment->paid_at ?? $payment->updated_at)->format('d/m/Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-10 text-center text-slate-400">Aucun paiement pour le moment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $payments->links() }}</div>
@endsection
