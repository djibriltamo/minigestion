<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(fn () => $this->withoutVite());

it('inscrit un utilisateur avec un mot de passe crypté et le rôle user', function () {
    $this->post('/register', [
        'name' => 'Awa Diallo',
        'email' => 'awa@example.com',
        'password' => 'motdepasse123',
        'password_confirmation' => 'motdepasse123',
    ])->assertRedirect(route('tasks.index'));

    $user = User::firstWhere('email', 'awa@example.com');

    expect($user)->not->toBeNull()
        ->and($user->password)->not->toBe('motdepasse123')
        ->and(Hash::check('motdepasse123', $user->password))->toBeTrue()
        ->and($user->role)->toBe(Role::User);

    $this->assertAuthenticatedAs($user);
});

it('refuse une inscription invalide', function () {
    User::factory()->create(['email' => 'deja@example.com']);

    $this->post('/register', [
        'name' => '',
        'email' => 'deja@example.com',
        'password' => 'court',
        'password_confirmation' => 'autre',
    ])->assertSessionHasErrors(['name', 'email', 'password']);

    $this->assertGuest();
});

it('connecte avec de bons identifiants et refuse les mauvais', function () {
    $user = User::factory()->create(['email' => 'a@example.com', 'password' => 'secret-1234']);

    $this->post('/login', ['email' => 'a@example.com', 'password' => 'mauvais'])
        ->assertSessionHasErrors('email');
    $this->assertGuest();

    $this->post('/login', ['email' => 'a@example.com', 'password' => 'secret-1234'])
        ->assertRedirect(route('tasks.index'));
    $this->assertAuthenticatedAs($user);
});

it('déconnecte l\'utilisateur', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post('/logout')->assertRedirect(route('login'));

    $this->assertGuest();
});

it('renvoie les invités vers la connexion', function () {
    $this->get('/tasks')->assertRedirect(route('login'));
});

it('empêche un utilisateur connecté de ne pas pouvoir choisir son rôle', function () {
    $this->post('/register', [
        'name' => 'Pirate',
        'email' => 'pirate@example.com',
        'password' => 'motdepasse123',
        'password_confirmation' => 'motdepasse123',
        'role' => 'super-admin',   // champ injecté à la main
    ]);

    expect(User::firstWhere('email', 'pirate@example.com')->role)->toBe(Role::User);
});
