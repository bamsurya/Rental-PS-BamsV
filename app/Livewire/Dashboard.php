<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Playstation;
use App\Models\Rental;

class Dashboard extends Component
{
    public function render()
    {
        return view('livewire.dashboard', [
            'totalPs' => Playstation::count(),
            'psDisewa' => Rental::where('status', 'disewa')->count(),
            'stokTersedia' => Playstation::sum('stok'),
            'rentals' => Rental::latest()->take(5)->get(),
        ]);
    }
}
