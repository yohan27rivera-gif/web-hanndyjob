<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified', 'perfil.completo'])
    ->name('dashboard');

// Después de registrarse: elegir si es trabajador o empleador
Volt::route('elegir-rol', 'onboarding.elegir-rol')
    ->middleware(['auth'])
    ->name('elegir-rol');

// Perfil de cada rol (crear, ver y editar). Solo entra quien tiene ese rol.
Volt::route('perfil/trabajador', 'perfil.trabajador')
    ->middleware(['auth', 'role:trabajador'])
    ->name('perfil.trabajador');

Volt::route('perfil/empleador', 'perfil.empleador')
    ->middleware(['auth', 'role:empleador'])
    ->name('perfil.empleador');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

require __DIR__.'/auth.php';
