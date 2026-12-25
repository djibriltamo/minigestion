<?php

use App\Enums\Role;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => $this->withoutVite());

it('affiche le bouton de thème et le logo', function () {
    $this->get('/products')->assertOk()->assertSee('theme-toggle');
});

it('exporte la liste des employés en PDF pour un admin', function () {
    $admin = User::factory()->role(Role::Admin)->create();
    Employee::factory(3)->create();

    $response = $this->actingAs($admin)->get('/employees/export/pdf');

    $response->assertOk();
    expect($response->headers->get('content-type'))->toContain('application/pdf');
});

it('refuse l\'export PDF à un simple user', function () {
    $user = User::factory()->role(Role::User)->create();

    $this->actingAs($user)->get('/employees/export/pdf')->assertForbidden();
});

it('range le contrat sur le disque privé et protège son téléchargement', function () {
    Storage::fake('local');
    $admin = User::factory()->role(Role::Admin)->create();

    $this->actingAs($admin)->post('/employees', [
        'name' => 'Awa Diallo',
        'email' => 'awa@example.com',
        'position' => 'developer',
        'salary' => 1800,
        'contract' => UploadedFile::fake()->create('contrat.pdf', 100, 'application/pdf'),
    ])->assertRedirect(route('employees.index'));

    $employee = Employee::firstOrFail();
    Storage::disk('local')->assertExists($employee->contract_path);

    $this->actingAs($admin)->get("/employees/{$employee->id}/contract")->assertOk();

    $user = User::factory()->role(Role::User)->create();
    $this->actingAs($user)->get("/employees/{$employee->id}/contract")->assertForbidden();
});

it('interroge l\'API Claude via le service (réponse simulée)', function () {
    config(['services.anthropic.key' => 'sk-test']);
    Http::fake([
        'api.anthropic.com/*' => Http::response([
            'content' => [['type' => 'text', 'text' => 'Cliquez sur Acheter.']],
        ], 200),
    ]);
    $user = User::factory()->role(Role::User)->create();

    $this->actingAs($user)->postJson('/assistant', [
        'messages' => [['role' => 'user', 'content' => 'Comment commander ?']],
    ])->assertOk()->assertJson(['reply' => 'Cliquez sur Acheter.']);

    Http::assertSent(fn ($request) => $request->hasHeader('x-api-key', 'sk-test')
        && $request['messages'][0]['content'] === 'Comment commander ?'
        && str_contains($request['system'], 'Utilisateur'));
});

it('prévient quand la clé de l\'assistant manque', function () {
    config(['services.anthropic.key' => null]);
    $user = User::factory()->role(Role::User)->create();

    $this->actingAs($user)->postJson('/assistant', [
        'messages' => [['role' => 'user', 'content' => 'Bonjour']],
    ])->assertOk()->assertJsonFragment(['reply' => "L'assistant n'est pas encore configuré : ajoutez ANTHROPIC_API_KEY dans le fichier .env."]);
});

it('refuse l\'assistant aux invités et aux conversations invalides', function () {
    $this->postJson('/assistant', ['messages' => [['role' => 'user', 'content' => 'Salut']]])
        ->assertUnauthorized();

    $user = User::factory()->role(Role::User)->create();

    $this->actingAs($user)->postJson('/assistant', [
        'messages' => [['role' => 'assistant', 'content' => 'Je commence']],
    ])->assertStatus(422);
});
