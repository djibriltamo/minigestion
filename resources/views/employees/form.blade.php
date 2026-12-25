@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="name" class="label">Nom</label>
        <input id="name" name="name" type="text" value="{{ old('name', $employee->name) }}" class="input" required>
        @error('name')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="email" class="label">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $employee->email) }}" class="input" required>
        @error('email')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="position" class="label">Poste</label>
        <select id="position" name="position" class="input" required>
            <option value="" disabled @selected(! old('position', $employee->position))>— Choisir —</option>
            @foreach (\App\Models\Employee::POSITIONS as $value => $label)
                <option value="{{ $value }}" @selected(old('position', $employee->position) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('position')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="salary" class="label">Salaire mensuel</label>
        <input id="salary" name="salary" type="number" step="0.01" min="0"
               value="{{ old('salary', $employee->salary) }}" class="input" required>
        @error('salary')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label for="payment_account" class="label">Compte de paiement (facultatif)</label>
        <input id="payment_account" name="payment_account" type="text"
               value="{{ old('payment_account', $employee->payment_account) }}" class="input">
        <p class="mt-1 text-xs text-slate-400">Sans compte de paiement, le paiement de cet employé échouera (utile pour tester).</p>
        @error('payment_account')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label for="contract" class="label">Contrat (PDF, 4 Mo max)</label>
        <input id="contract" name="contract" type="file" accept="application/pdf"
            class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100">
        @if ($employee->contract_path)
            <p class="mt-2 text-xs text-slate-500">
                <a href="{{ route('employees.contract', $employee) }}" class="text-indigo-600 hover:underline">Télécharger le contrat actuel</a>
                (un nouvel envoi le remplace)
            </p>
        @endif
        @error('contract')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label class="flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_active" value="1" class="rounded border-slate-300"
                   @checked(old('is_active', $employee->is_active))>
            Employé actif (peut être payé)
        </label>
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button type="submit" class="btn-primary disabled:opacity-50">{{ $submit }}</button>
    <a href="{{ route('employees.index') }}" class="btn-secondary">Annuler</a>
</div>
