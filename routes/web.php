<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HouseholdController;
use App\Http\Controllers\MovementController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'account', ['register' => false])->name('login');
    Route::view('/registro', 'account', ['register' => true])->name('register');
    // Cinco intentos por minuto desde la misma dirección: frena a quien prueba contraseñas.
    Route::post('/login', [AccountController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    Route::post('/registro', [AccountController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/salir', [AccountController::class, 'logout'])->name('logout');
    Route::get('/movimientos', [MovementController::class, 'index'])->name('movements');
    Route::get('/movimientos/nuevo', [MovementController::class, 'create'])->name('movements.create');
    Route::post('/movimientos', [MovementController::class, 'store'])->name('movements.store');
    Route::get('/movimientos/{movement}/editar', [MovementController::class, 'edit'])->whereNumber('movement')->name('movements.edit');
    Route::put('/movimientos/{movement}', [MovementController::class, 'update'])->whereNumber('movement')->name('movements.update');
    Route::delete('/movimientos/{movement}', [MovementController::class, 'destroy'])->whereNumber('movement')->name('movements.destroy');
    Route::get('/hogar', [HouseholdController::class, 'index'])->name('household');
    Route::post('/hogar', [HouseholdController::class, 'store'])->name('household.store');
    Route::post('/hogar/{household}/seleccionar', [HouseholdController::class, 'select'])->whereNumber('household')->name('household.select');
    Route::post('/hogar/integrantes', [HouseholdController::class, 'addMember'])->name('household.member');
    Route::post('/hogar/presupuesto', [HouseholdController::class, 'budget'])->name('household.budget');
});
