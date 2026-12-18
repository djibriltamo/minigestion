<?php

use App\Enums\Role;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => $this->withoutVite());

it('permet à un invité de consulter les produits', function () {
    Product::factory()->create(['name' => 'Clavier mécanique']);

    $this->get('/products')->assertOk()->assertSee('Clavier mécanique');
});

it('refuse la création à un simple user', function () {
    $user = User::factory()->role(Role::User)->create();

    $this->actingAs($user)->get('/products/create')->assertForbidden();
});

it('crée un produit avec image', function () {
    Storage::fake('public');
    $admin = User::factory()->role(Role::Admin)->create();

    $this->actingAs($admin)->post('/products', [
        'name' => 'Clavier',
        'category' => 'accessoires',
        'price' => 29.90,
        'stock' => 5,
        'image' => UploadedFile::fake()->image('clavier.jpg'),
    ])->assertRedirect(route('products.index'));

    $product = Product::firstOrFail();
    expect($product->sku)->toStartWith('PRD-');
    Storage::disk('public')->assertExists($product->image_path);
});

it('valide les champs obligatoires', function () {
    $admin = User::factory()->role(Role::Admin)->create();

    $this->actingAs($admin)->post('/products', [])
        ->assertSessionHasErrors(['name', 'category', 'price', 'stock']);
});

it('filtre les produits par recherche', function () {
    Product::factory()->create(['name' => 'Clavier mécanique']);
    Product::factory()->create(['name' => 'Souris sans fil']);

    $this->get('/products?q=Clavier')
        ->assertSee('Clavier mécanique')
        ->assertDontSee('Souris sans fil');
});
