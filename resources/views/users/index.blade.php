@extends('layouts.app')
@section('title', 'Liste des Utilisateurs')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold">Utilisateurs</h1>
    <p class="text-sm text-slate-500">{{ $users->total() }} compte(s)</p>
</div>

<div class="overflow-x-auto rounded-xl bg-white shadow">
    <table class="w-full min-w-[48rem] divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-4 py-3">Nom</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Rôle actuel</th>
                <th class="px-4 py-3">Changer le rôle</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($users as $u)
                @php($isMe = $u->is(auth()->user()))
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 font-medium">{{ $u->name }} @if($isMe)<span class="text-xs text-slate-400">(vous)</span>@endif</td>
                    <td class="px-4 py-3 text-slate-500">{{ $u->email }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $u->role->badgeClasses() }}">
                            {{ $u->role->label() }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <form method="POST" action="{{ route('users.update', $u) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PUT')
                            <select name="role" @disabled($isMe)
                                    class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm disabled:bg-slate-100 disabled:text-slate-400">
                                @foreach (\App\Enums\Role::cases() as $role)
                                    <option value="{{ $role->value }}" @selected($u->role === $role)>{{ $role->label() }}</option>
                                @endforeach
                            </select>
                            <button type="submit" @disabled($isMe) class="btn-edit disabled:opacity-40">Enregistrer</button>
                        </form>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end">
                            @unless ($isMe)
                                <form method="POST" action="{{ route('users.destroy', $u) }}"
                                      onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Supprimer</button>
                                </form>
                            @endunless
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $users->links() }}</div>
@endsection
