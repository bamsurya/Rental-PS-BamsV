<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;
use App\Livewire\RentalIndex;
use App\Livewire\PlaystationIndex;
use App\Livewire\PlaystationCreate;
use App\Livewire\PelangganIndex;
use App\Livewire\PlaystationEdit;
use App\Livewire\Checkout;

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Authenticated (user & admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', Dashboard::class)
        ->name('dashboard');

    Route::get('/rentals', RentalIndex::class)
        ->name('rentals');

    Route::get('/checkout', Checkout::class)
        ->name('checkout');

    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');

});

/*
|--------------------------------------------------------------------------
| Admin only
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/playstations', PlaystationIndex::class)
        ->name('playstations');

    Route::get('/playstations/create', PlaystationCreate::class)
        ->name('playstations.create');

    Route::get('/playstations/{id}/edit', PlaystationEdit::class)
        ->name('playstations.edit');

    Route::get('/pelanggans', PelangganIndex::class)
        ->name('pelanggans');

});

require __DIR__.'/auth.php';
