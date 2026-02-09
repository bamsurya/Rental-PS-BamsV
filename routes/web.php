<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;
use App\Livewire\Dashboard;
use App\Livewire\RentalIndex;
use App\Livewire\PlaystationIndex;
use App\Livewire\PlaystationCreate;
use App\Livewire\PelangganIndex;
use App\Livewire\PlaystationEdit;
use App\Livewire\HistorySewaIndex;

Route::get('/', Home::class)->name('home');

Route::middleware(['auth'])->group(function () {

    // Dashboard - Accessible by both admin and user
    Route::get('/dashboard', Dashboard::class)->name('dashboard');

    // PlayStation - Accessible by both admin and user
    Route::middleware(['role:admin,user'])->group(function () {
        Route::get('/playstations', PlaystationIndex::class)->name('playstations');
    });

    // History Sewa - Accessible by both admin and user
    Route::middleware(['role:admin,user'])->group(function () {
        Route::get('/history-sewa', HistorySewaIndex::class)->name('history-sewa.index');
    });

    // Admin Only Routes
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/playstations/create', PlaystationCreate::class)->name('playstations.create');
        Route::get('/playstations/{id}/edit', PlaystationEdit::class)->name('playstations.edit');
        
        Route::get('/pelanggans', PelangganIndex::class)->name('pelanggans');
        
        Route::get('/rentals', RentalIndex::class)->name('rentals');
    });

    Route::view('/profile', 'profile')->name('profile');
});

require __DIR__.'/auth.php';