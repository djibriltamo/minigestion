<!DOCTYPE html>
<html lang="fr">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Liste des employés</title>
    <style>
        @page { margin: 28px 32px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        h1 { font-size: 18px; margin: 0 0 4px; color: #4338ca; }
        .meta { color: #64748b; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #4f46e5; color: #ffffff; text-align: left; padding: 7px 8px; font-size: 10px; }
        td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; }
        td.even { background: #f8fafc; }
        .right { text-align: right; }
        .badge { padding: 2px 6px; font-size: 9px; }
        .paid { background: #dcfce7; color: #15803d; }
        .failed { background: #fee2e2; color: #b91c1c; }
        .none { background: #f1f5f9; color: #475569; }
        tfoot td { font-weight: bold; border-top: 2px solid #4f46e5; border-bottom: none; }
    </style>
</head>
<body>
    <h1>MiniGestion : liste des employés</h1>
    <p class="meta">Période de paie {{ $period }} · généré le {{ now()->translatedFormat('d F Y à H:i') }} · {{ $employees->count() }} employé(s)</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Poste</th>
                <th class="right">Salaire</th>
                <th>Statut</th>
                <th>Paie {{ $period }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($employees as $employee)
                @php($payment = $employee->payments->first())
                @php($class = $loop->even ? 'even' : '')
                <tr>
                    <td class="{{ $class }}">{{ $loop->iteration }}</td>
                    <td class="{{ $class }}">{{ $employee->name }}</td>
                    <td class="{{ $class }}">{{ $employee->email }}</td>
                    <td class="{{ $class }}">{{ \App\Models\Employee::POSITIONS[$employee->position] ?? $employee->position }}</td>
                    <td class="{{ $class }} right">{{ money($employee->salary) }}</td>
                    <td class="{{ $class }}">{{ $employee->is_active ? 'Actif' : 'Inactif' }}</td>
                    <td class="{{ $class }}">
                        @if ($payment)
                            <span class="badge {{ $payment->status->value === 'paid' ? 'paid' : 'failed' }}">{{ $payment->status->label() }}</span>
                        @else
                            <span class="badge none">Non payé</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4">Masse salariale mensuelle (employés actifs)</td>
                <td class="right">{{ money($total) }}</td>
                <td colspan="2"></td>
            </tr>
        </tfoot>
    </table>
</body>
</html>
