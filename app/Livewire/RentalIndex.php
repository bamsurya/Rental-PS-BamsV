<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Rental;
use App\Models\Playstation;

class RentalIndex extends Component
{
    public function render()
    {
        return view('livewire.rental-index', [
            'rentals' => Rental::latest()->get()
        ]);
    }

    public function kembalikan($id)
    {
    $rental = Rental::findOrFail($id);

    if ($rental->status === 'kembali') return;

    $rental->update(['status' => 'kembali']);

    $rental->playstation->increment('stok');
     }
}

