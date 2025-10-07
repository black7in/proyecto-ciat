<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');

    Volt::route('clientes', 'clientes')->name('clientes');
    Volt::route('unidades', 'unidades.index')->name('unidades');
    Volt::route('semillas', 'semilla.index')->name('semillas');
    Volt::route('vegetales', 'vegetales.index')->name('vegetales');
    Volt::route('insectos', 'insectos.index')->name('insectos');
    Volt::route('acaros', 'acaros.index')->name('acaros');

    Volt::route('muestras', 'muestras.index')->name('muestras');
});

require __DIR__.'/auth.php';
