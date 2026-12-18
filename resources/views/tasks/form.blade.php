@csrf

<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="title" class="label">Titre</label>
        <input id="title" name="title" type="text" value="{{ old('title', $task->title) }}" class="input" required>
        @error('title')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="status" class="label">Statut</label>
        <select id="status" name="status" class="input">
            @foreach (\App\Models\Task::STATUSES as $value => $label)
                <option value="{{ $value }}" @selected(old('status', $task->status) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('status')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="priority" class="label">Priorité</label>
        <select id="priority" name="priority" class="input">
            @foreach (\App\Models\Task::PRIORITIES as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', $task->priority) === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('priority')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div>
        <label for="due_date" class="label">Échéance</label>
        <input id="due_date" name="due_date" type="date"
               value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}" class="input">
        @error('due_date')<p class="error">{{ $message }}</p>@enderror
    </div>

    <div class="md:col-span-2">
        <label for="description" class="label">Description</label>
        <textarea id="description" name="description" rows="4" class="input">{{ old('description', $task->description) }}</textarea>
        @error('description')<p class="error">{{ $message }}</p>@enderror
    </div>
</div>

<div class="mt-6 flex gap-3">
    <button type="submit" class="btn-primary">{{ $submit }}</button>
    <a href="{{ route('tasks.index') }}" class="btn-secondary">Annuler</a>
</div>
