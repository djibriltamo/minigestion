<?php

use App\Enums\Role;
use App\Models\Task;
use App\Models\User;

beforeEach(fn () => $this->withoutVite());

it('pagine les tâches par 10', function () {
    $user = User::factory()->role(Role::User)->create();
    Task::factory(25)->for($user)->create();

    $this->actingAs($user)->get('/tasks')
        ->assertOk()
        ->assertViewHas('tasks', fn ($tasks) => $tasks->count() === 10 && $tasks->total() === 25);

    $this->actingAs($user)->get('/tasks?page=3')
        ->assertViewHas('tasks', fn ($tasks) => $tasks->count() === 5);
});

it('crée, modifie et supprime sa tâche', function () {
    $user = User::factory()->role(Role::User)->create();

    $this->actingAs($user)->post('/tasks', [
        'title' => 'Ma tâche',
        'status' => 'todo',
        'priority' => 'medium',
    ])->assertRedirect(route('tasks.index'));

    $task = Task::firstOrFail();
    expect($task->user_id)->toBe($user->id);

    $this->actingAs($user)->put("/tasks/{$task->id}", [
        'title' => 'Modifiée',
        'status' => 'done',
        'priority' => 'high',
    ])->assertRedirect(route('tasks.index'));

    expect($task->fresh()->title)->toBe('Modifiée')
        ->and($task->fresh()->status)->toBe('done');

    $this->actingAs($user)->delete("/tasks/{$task->id}")->assertRedirect(route('tasks.index'));

    expect(Task::count())->toBe(0);
});

it('refuse une tâche sans titre ou avec un statut inconnu', function () {
    $user = User::factory()->role(Role::User)->create();

    $this->actingAs($user)->post('/tasks', ['title' => '', 'status' => 'inconnu', 'priority' => 'medium'])
        ->assertSessionHasErrors(['title', 'status']);
});
