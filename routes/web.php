<?php

use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
    Route::get('/customers', [CustomerController::class, 'index'])
    ->name('customers.index');

    Route::get('/customers/{customer}', [CustomerController::class, 'show'])
    ->name('customers.show');

    Route::post('/customers/{customer}/predict', [CustomerController::class, 'predict'])
        ->name('customers.predict');
});

require __DIR__.'/settings.php';
