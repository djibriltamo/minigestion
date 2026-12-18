<?php

use App\Enums\Role;
use App\Models\Task;
use App\Models\User;

beforeEach(fn () => $this->withoutVite());

it('interdit la création de tâche à un visiteur', function () {
    $visitor = User::factory()->role(Role::Visitor)->create();

    $this->actingAs($visitor)->get('/tasks/create')->assertForbidden();
});

it('empêche un user de modifier la tâche d\'un autre', function () {
    $user = User::factory()->role(Role::User)->create();
    $task = Task::factory()->create(); // appartient à un autre utilisateur

    $this->actingAs($user)->get("/tasks/{$task->id}/edit")->assertForbidden();
});

it('autorise un admin à modifier toutes les tâches', function () {
    $admin = User::factory()->role(Role::Admin)->create();
    $task = Task::factory()->create();

    $this->actingAs($admin)->get("/tasks/{$task->id}/edit")->assertOk();
});

it('réserve la liste des utilisateurs au super-admin', function (Role $role, int $status) {
    $user = User::factory()->role($role)->create();

    $this->actingAs($user)->get('/users')->assertStatus($status);
})->with([
    [Role::Visitor, 403],
    [Role::User, 403],
    [Role::Admin, 403],
    [Role::SuperAdmin, 200],
]);
