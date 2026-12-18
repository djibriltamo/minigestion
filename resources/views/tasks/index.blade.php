@extends('layouts.app')
@section('title', 'Mes tâches')

@section('content')
<div class="mb-6 flex items-center justify-between">
    <div>
        <h1 class="text-2xl font-bold">Listes de mes tâches</h1>
        <p class="text-sm text-slate-500">{{ $tasks->total() }} tâche(s) au total</p>
    </div>

    @can('create', \App\Models\Task::class)
        <a href="{{ route('tasks.create') }}" class="btn-primary">
            + Ajouter une tâche
        </a>
    @endcan
</div>

<div class="overflow-hidden rounded-xl bg-white shadow">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-left text-xs uppercase tracking-wide text-slate-500">
            <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Titre</th>
                <th class="px-4 py-3">Statut</th>
                <th class="px-4 py-3">Priorité</th>
                <th class="px-4 py-3">Échéance</th>
                <th class="px-4 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse ($tasks as $task)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 text-slate-400">{{ $tasks->firstItem() + $loop->index }}</td>
                    <td class="px-4 py-3 font-medium">{{ $task->title }}</td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $task->statusClasses() }}">
                            {{ \App\Models\Task::STATUSES[$task->status] }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="rounded-full px-2.5 py-1 text-xs font-medium {{ $task->priorityClasses() }}">
                            {{ \App\Models\Task::PRIORITIES[$task->priority] }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-slate-500">{{ $task->due_date?->format('d/m/Y') ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-2">
                            @can('update', $task)
                                <a href="{{ route('tasks.edit', $task) }}" class="btn-edit">Modifier</a>
                            @endcan

                            @can('delete', $task)
                                <form method="POST" action="{{ route('tasks.destroy', $task) }}"
                                    onsubmit="return confirm('Supprimer cette tâche ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-danger">Supprimer</button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-10 text-center text-slate-400">Aucune tâche pour le moment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $tasks->links() }}
</div>
@endsection
