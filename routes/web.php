<?php

use App\Http\Controllers\OfertaEmpleoController;
use App\Http\Controllers\PerfilEmpleadorController;
use App\Http\Controllers\PerfilTrabajadorController;
use App\Http\Controllers\RolController;
use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified', 'perfil.completo'])
    ->name('dashboard');

// Después de registrarse: elegir si es trabajador o empleador
Route::middleware('auth')->controller(RolController::class)->group(function () {
    Route::get('elegir-rol', 'create')->name('elegir-rol');
    Route::post('elegir-rol', 'store')->name('elegir-rol.store');
});

// CRUD del perfil de trabajador. Solo entra quien tiene el rol "trabajador".
Route::middleware(['auth', 'role:trabajador'])
    ->prefix('perfil/trabajador')
    ->name('perfil.trabajador.')
    ->controller(PerfilTrabajadorController::class)
    ->group(function () {
        Route::get('/', 'show')->name('show');            // ver
        Route::get('crear', 'create')->name('create');     // formulario crear
        Route::post('/', 'store')->name('store');          // guardar nuevo
        Route::get('editar', 'edit')->name('edit');        // formulario editar
        Route::put('/', 'update')->name('update');         // guardar cambios
        Route::delete('/', 'destroy')->name('destroy');    // eliminar
    });

// CRUD del perfil de empleador. Solo entra quien tiene el rol "empleador".
Route::middleware(['auth', 'role:empleador'])
    ->prefix('perfil/empleador')
    ->name('perfil.empleador.')
    ->controller(PerfilEmpleadorController::class)
    ->group(function () {
        Route::get('/', 'show')->name('show');
        Route::get('crear', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('editar', 'edit')->name('edit');
        Route::put('/', 'update')->name('update');
        Route::delete('/', 'destroy')->name('destroy');
    });

// CRUD de ofertas de empleo. Solo empleadores con su perfil completo.
// Route::resource crea: index, create, store, show, edit, update, destroy (ver README).
Route::middleware(['auth', 'role:empleador', 'perfil.completo'])->group(function () {
    Route::patch('ofertas/{oferta}/estado', [OfertaEmpleoController::class, 'cambiarEstado'])->name('ofertas.estado');
    Route::resource('ofertas', OfertaEmpleoController::class)->parameters(['ofertas' => 'oferta']);
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
