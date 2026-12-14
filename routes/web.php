<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\EquipmentImageController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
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

    Route::get('/calendario', [CalendarioController::class, 'index'])->name('calendario.index');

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

        Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/nuevo', [UserController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/{user}/editar', [UserController::class, 'edit'])
            ->whereNumber('user')->name('usuarios.edit');
        Route::put('/usuarios/{user}', [UserController::class, 'update'])
            ->whereNumber('user')->name('usuarios.update');
        Route::delete('/usuarios/{user}', [UserController::class, 'destroy'])
            ->whereNumber('user')->name('usuarios.destroy');

        Route::get('/categorias', [CategoryController::class, 'index'])->name('categorias.index');
        Route::get('/categorias/nueva', [CategoryController::class, 'create'])->name('categorias.create');
        Route::post('/categorias', [CategoryController::class, 'store'])->name('categorias.store');
        Route::get('/categorias/{category}/editar', [CategoryController::class, 'edit'])
            ->whereNumber('category')->name('categorias.edit');
        Route::put('/categorias/{category}', [CategoryController::class, 'update'])
            ->whereNumber('category')->name('categorias.update');
        Route::delete('/categorias/{category}', [CategoryController::class, 'destroy'])
            ->whereNumber('category')->name('categorias.destroy');

        Route::get('/proveedores', [SupplierController::class, 'index'])->name('proveedores.index');
        Route::get('/proveedores/nuevo', [SupplierController::class, 'create'])->name('proveedores.create');
        Route::post('/proveedores', [SupplierController::class, 'store'])->name('proveedores.store');
        Route::get('/proveedores/{supplier}/editar', [SupplierController::class, 'edit'])
            ->whereNumber('supplier')->name('proveedores.edit');
        Route::put('/proveedores/{supplier}', [SupplierController::class, 'update'])
            ->whereNumber('supplier')->name('proveedores.update');
        Route::delete('/proveedores/{supplier}', [SupplierController::class, 'destroy'])
            ->whereNumber('supplier')->name('proveedores.destroy');

        Route::get('/configuracion', [SettingController::class, 'edit'])->name('configuracion.edit');
        Route::put('/configuracion', [SettingController::class, 'update'])->name('configuracion.update');

        Route::get('/reportes', [ReportController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/csv', [ReportController::class, 'csv'])->name('reportes.csv');
    });
});
