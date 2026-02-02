<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Dashboard;
use App\Livewire\RentalIndex;
use App\Livewire\PlaystationIndex;
use App\Livewire\PlaystationCreate;
use App\Livewire\PelangganIndex;
use App\Livewire\PlaystationEdit;
use App\Livewire\Checkout;

Route::get('/checkout', Checkout::class)
    ->middleware('auth');

Route::view('/', 'welcome');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    Route::get('/rentals', RentalIndex::class)->name('rentals');

    Route::get('/playstations', PlaystationIndex::class)->name('playstations');
    Route::get('/playstations/create', PlaystationCreate::class)->name('playstations.create');

    Route::get('/pelanggans', PelangganIndex::class)->name('pelanggans');

    Route::get('/profile', function () {
        return view('profile');
    })->name('profile');

    Route::get('/playstations/{id}/edit', PlaystationEdit::class);

});

require __DIR__.'/auth.php';
