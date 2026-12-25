<?php

use App\Enums\Role;
use App\Jobs\ProcessSalaryPayment;
use App\Mail\OrderPlaced;
use App\Models\Employee;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Notifications\OrderStatusChanged;
use App\Services\SalaryPaymentService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

beforeEach(fn () => $this->withoutVite());

it('met en file le mail de confirmation à l\'achat', function () {
    Mail::fake();
    $user = User::factory()->role(Role::User)->create();
    $product = Product::factory()->create(['stock' => 5]);

    $this->actingAs($user)->post('/orders', [
        'product_id' => $product->id,
        'quantity' => 1,
        'address' => '12 rue des Lilas',
    ]);

    Mail::assertQueued(OrderPlaced::class, fn ($mail) => $mail->hasTo($user->email));
});

it('notifie le client quand un admin change le statut', function () {
    Notification::fake();
    $admin = User::factory()->role(Role::Admin)->create();
    $customer = User::factory()->role(Role::User)->create();
    $product = Product::factory()->create(['stock' => 10]);
    $order = Order::factory()->for($customer)->for($product)
        ->create(['status' => 'pending', 'quantity' => 1]);

    $this->actingAs($admin)->put("/orders/{$order->id}", [
        'quantity' => 1,
        'address' => '12 rue des Lilas',
        'status' => 'confirmed',
    ])->assertRedirect(route('orders.index'));

    Notification::assertSentTo($customer, OrderStatusChanged::class);
});

it('liste puis marque comme lue une notification', function () {
    $customer = User::factory()->role(Role::User)->create();
    $order = Order::factory()->for($customer)->for(Product::factory())
        ->create(['status' => 'shipped']);

    $customer->notify(new OrderStatusChanged($order));

    $this->actingAs($customer)->get('/notifications')->assertSee('Expédiée');

    $id = $customer->notifications()->firstOrFail()->id;
    $this->actingAs($customer)->post("/notifications/{$id}/read")->assertRedirect();

    expect($customer->fresh()->unreadNotifications)->toHaveCount(0);
});

it('prévient l\'admin quand un paiement du lot échoue', function () {
    $admin = User::factory()->role(Role::Admin)->create();
    $employee = Employee::factory()->create(['payment_account' => null, 'is_active' => true]);

    (new ProcessSalaryPayment($employee->id, '2026-12', $admin->id))
        ->handle(app(SalaryPaymentService::class));

    expect($admin->unreadNotifications)->toHaveCount(1);
});
