<?php

use App\Enums\OrderStatus;
use App\Enums\Role;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

beforeEach(fn () => $this->withoutVite());

it('décrémente le stock quand un user achète', function () {
    $user = User::factory()->role(Role::User)->create();
    $product = Product::factory()->create(['stock' => 10, 'price' => 20]);

    $this->actingAs($user)->post('/orders', [
        'product_id' => $product->id,
        'quantity' => 3,
        'address' => '12 rue des Lilas',
    ])->assertRedirect(route('orders.index'));

    $order = Order::firstOrFail();

    expect($product->fresh()->stock)->toBe(7)
        ->and($order->user_id)->toBe($user->id)
        ->and($order->total)->toBe(60.0)
        ->and($order->status)->toBe(OrderStatus::Pending);
});

it('refuse une commande au-delà du stock', function () {
    $user = User::factory()->role(Role::User)->create();
    $product = Product::factory()->create(['stock' => 2]);

    $this->actingAs($user)->post('/orders', [
        'product_id' => $product->id,
        'quantity' => 5,
        'address' => '12 rue des Lilas',
    ])->assertSessionHasErrors('quantity');

    expect(Order::count())->toBe(0)
        ->and($product->fresh()->stock)->toBe(2);
});

it('interdit les commandes au visiteur', function () {
    $visitor = User::factory()->role(Role::Visitor)->create();

    $this->actingAs($visitor)->get('/orders')->assertForbidden();
});

it('empêche un user de modifier la commande d\'un autre', function () {
    $user = User::factory()->role(Role::User)->create();
    $order = Order::factory()->create(['status' => 'pending']);

    $this->actingAs($user)->get("/orders/{$order->id}/edit")->assertForbidden();
});

it('remet le stock quand on annule', function () {
    $user = User::factory()->role(Role::User)->create();
    $product = Product::factory()->create(['stock' => 7]);
    $order = Order::factory()->for($user)->for($product)
        ->create(['quantity' => 3, 'status' => 'pending']);

    $this->actingAs($user)->patch("/orders/{$order->id}/cancel")->assertRedirect();

    expect($product->fresh()->stock)->toBe(10)
        ->and($order->fresh()->status)->toBe(OrderStatus::Cancelled);
});

it('montre à chacun les bonnes commandes', function () {
    $user = User::factory()->role(Role::User)->create();
    $admin = User::factory()->role(Role::Admin)->create();

    $mine = Product::factory()->create(['name' => 'Alpha']);
    $other = Product::factory()->create(['name' => 'Beta']);
    Order::factory()->for($user)->for($mine)->create();
    Order::factory()->for($admin)->for($other)->create();

    $this->actingAs($user)->get('/orders')->assertSee('Alpha')->assertDontSee('Beta');
    $this->actingAs($admin)->get('/orders')->assertSee('Alpha')->assertSee('Beta');
});
