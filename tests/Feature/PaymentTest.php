<?php

use App\Enums\PaymentStatus;
use App\Enums\Role;
use App\Jobs\ProcessSalaryPayment;
use App\Models\Employee;
use App\Models\Payment;
use App\Models\User;
use App\Services\SalaryPaymentService;
use Illuminate\Support\Facades\Queue;

beforeEach(fn () => $this->withoutVite());

it('paye le salaire fixé de l\'employé', function () {
    $admin = User::factory()->role(Role::Admin)->create();
    $employee = Employee::factory()->create(['salary' => 1500, 'payment_account' => 'ACC-1', 'is_active' => true]);

    $this->actingAs($admin)->post("/employees/{$employee->id}/pay", ['period' => '2026-12'])
        ->assertRedirect();

    $payment = Payment::firstOrFail();

    expect($payment->status)->toBe(PaymentStatus::Paid)
        ->and((float) $payment->amount)->toBe(1500.0)
        ->and($payment->reference)->toStartWith('PAY-')
        ->and($payment->paid_by)->toBe($admin->id);
});

it('enregistre un échec puis le corrige au nouvel essai', function () {
    $employee = Employee::factory()->create(['payment_account' => null, 'is_active' => true]);
    $service = app(SalaryPaymentService::class);

    $first = $service->pay($employee, '2026-12');
    expect($first->status)->toBe(PaymentStatus::Failed)
        ->and($first->failure_reason)->not->toBeNull();

    $employee->update(['payment_account' => 'ACC-9']);
    $second = $service->pay($employee, '2026-12');

    expect($second->status)->toBe(PaymentStatus::Paid)
        ->and(Payment::count())->toBe(1);
});

it('ne paie jamais deux fois la même période', function () {
    $employee = Employee::factory()->create(['payment_account' => 'ACC-1', 'is_active' => true]);
    $service = app(SalaryPaymentService::class);

    $service->pay($employee, '2026-12');
    $service->pay($employee, '2026-12');

    expect(Payment::count())->toBe(1);
});

it('met un job en file par employé sélectionné', function () {
    Queue::fake();
    $admin = User::factory()->role(Role::Admin)->create();
    $employees = Employee::factory(2)->create(['is_active' => true]);

    $this->actingAs($admin)->post('/payments/bulk', [
        'mode' => 'selected',
        'period' => '2026-12',
        'employees' => $employees->pluck('id')->all(),
    ])->assertRedirect();

    Queue::assertPushed(ProcessSalaryPayment::class, 2);
});

it('exécute le job de paiement', function () {
    $employee = Employee::factory()->create(['payment_account' => 'ACC-1', 'is_active' => true]);

    (new ProcessSalaryPayment($employee->id, '2026-12'))->handle(app(SalaryPaymentService::class));

    expect(Payment::firstOrFail()->status)->toBe(PaymentStatus::Paid);
});

it('réserve la paie aux admins', function (Role $role, int $status) {
    $user = User::factory()->role($role)->create();

    $this->actingAs($user)->get('/employees')->assertStatus($status);
})->with([
    [Role::Visitor, 403],
    [Role::User, 403],
    [Role::Admin, 200],
    [Role::SuperAdmin, 200],
]);
