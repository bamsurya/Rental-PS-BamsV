<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;
use App\Livewire\Dashboard;
use App\Livewire\RentalIndex;
use App\Livewire\PlaystationIndex;
use App\Livewire\PlaystationCreate;
use App\Livewire\PelangganIndex;
use App\Livewire\PlaystationEdit;


Route::get('/', Home::class)->name('home');

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    Route::get('/rentals', RentalIndex::class)->name('rentals');

    Route::get('/playstations', PlaystationIndex::class)->name('playstations');
    Route::get('/playstations/create', PlaystationCreate::class)->name('playstations.create');
    Route::get('/playstations/{id}/edit', PlaystationEdit::class)->name('playstations.edit');

    Route::get('/pelanggans', PelangganIndex::class)->name('pelanggans');

    Route::view('/profile', 'profile')->name('profile');
});

require __DIR__.'/auth.php';
