<?php

use App\Http\Controllers\AssistantController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/products');

Route::get('/locale/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['fr', 'en'], true), 404);
    session(['locale' => $locale]);

    return back();
})->name('locale');

// 1) Invités uniquement : inscription et connexion
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

// 2) Produits, gestion : admin et super-admin.
//    À placer AVANT les routes publiques (sinon /products/create serait lu comme /products/{product}).
Route::middleware(['auth', 'can:manage-content'])->group(function () {
    Route::resource('products', ProductController::class)->except(['index', 'show']);
});

// 3) Produits, consultation : publique (invités ET connectés), donc dans AUCUN groupe
Route::get('/products/suggest', [ProductController::class, 'suggest'])->name('products.suggest');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])
    ->whereNumber('product')
    ->name('products.show');

// 4) Utilisateurs connectés
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::resource('tasks', TaskController::class)->except('show');

    Route::resource('users', UserController::class)
        ->only(['index', 'update', 'destroy'])
        ->middleware('can:viewAny,'.User::class);

    Route::resource('orders', OrderController::class)->except('show');
    Route::patch('/orders/{order}/cancel', [OrderController::class, 'cancel'])->name('orders.cancel');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/assistant', AssistantController::class)
        ->middleware('throttle:15,1')
        ->name('assistant.ask');
});

// 5) Paie : admin et super-admin uniquement
Route::middleware(['auth', 'role:admin,super-admin'])->group(function () {
    Route::resource('employees', EmployeeController::class)->except('show');
    Route::post('/employees/{employee}/pay', [PaymentController::class, 'pay'])->name('employees.pay');
    Route::get('/employees/export/pdf', [EmployeeController::class, 'exportPdf'])->name('employees.pdf');
    Route::get('/employees/{employee}/contract', [EmployeeController::class, 'contract'])->name('employees.contract');

    Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
    Route::post('/payments/bulk', [PaymentController::class, 'bulk'])->name('payments.bulk');
});
