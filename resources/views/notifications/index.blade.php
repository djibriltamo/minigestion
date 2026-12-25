@extends('layouts.app')
@section('title', __('Notifications'))

@section('content')
<div class="mb-6 flex items-center justify-between">
    <h1 class="text-2xl font-bold">{{ __('Notifications') }}</h1>

    @if (auth()->user()->unreadNotifications()->count() > 0)
        <form method="POST" action="{{ route('notifications.readAll') }}">
            @csrf
            <button type="submit" class="btn-secondary">Tout marquer comme lu</button>
        </form>
    @endif
</div>

<div class="divide-y divide-slate-100 overflow-hidden rounded-xl bg-white shadow">
    @forelse ($notifications as $notification)
        <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
            @csrf
            <button type="submit"
                    class="flex w-full items-start justify-between gap-4 px-4 py-4 text-left hover:bg-slate-50 {{ $notification->read_at ? '' : 'bg-indigo-50' }}">
                <span class="text-sm {{ $notification->read_at ? 'text-slate-500' : 'font-medium' }}">
                    {{ $notification->data['message'] }}
                </span>
                <span class="shrink-0 text-xs text-slate-400">{{ $notification->created_at->diffForHumans() }}</span>
            </button>
        </form>
    @empty
        <p class="px-4 py-10 text-center text-slate-400">Aucune notification.</p>
    @endforelse
</div>

<div class="mt-6">{{ $notifications->links() }}</div>
@endsection
