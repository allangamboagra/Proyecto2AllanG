<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\EquipmentImageController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'mostrarLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('equipos.index'))->name('inicio');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/equipos', [EquipmentController::class, 'index'])->name('equipos.index');
    Route::get('/equipos/{equipment}', [EquipmentController::class, 'show'])
        ->whereNumber('equipment')->name('equipos.show');
    Route::get('/imagenes/{image}', [EquipmentImageController::class, 'show'])
        ->whereNumber('image')->name('equipos.imagen');

    Route::get('/prestamos', [LoanController::class, 'index'])->name('prestamos.index');
    Route::get('/prestamos/{loan}', [LoanController::class, 'show'])
        ->whereNumber('loan')->name('prestamos.show');

    Route::middleware('rol:operador')->group(function () {
        Route::get('/prestamos/nuevo', [LoanController::class, 'create'])->name('prestamos.create');
        Route::post('/prestamos', [LoanController::class, 'store'])->name('prestamos.store');
        Route::post('/prestamos/{loan}/estado', [LoanController::class, 'cambiarEstado'])
            ->whereNumber('loan')->name('prestamos.estado');
    });

    Route::middleware('rol:admin')->group(function () {
        Route::get('/equipos/nuevo', [EquipmentController::class, 'create'])->name('equipos.create');
        Route::post('/equipos', [EquipmentController::class, 'store'])->name('equipos.store');
        Route::get('/equipos/{equipment}/editar', [EquipmentController::class, 'edit'])
            ->whereNumber('equipment')->name('equipos.edit');
        Route::put('/equipos/{equipment}', [EquipmentController::class, 'update'])
            ->whereNumber('equipment')->name('equipos.update');
        Route::delete('/equipos/{equipment}', [EquipmentController::class, 'destroy'])
            ->whereNumber('equipment')->name('equipos.destroy');
        Route::post('/equipos/{equipment}/imagenes', [EquipmentImageController::class, 'store'])
            ->whereNumber('equipment')->name('equipos.imagenes.store');
        Route::delete('/imagenes/{image}', [EquipmentImageController::class, 'destroy'])
            ->whereNumber('image')->name('equipos.imagenes.destroy');
    });
});
