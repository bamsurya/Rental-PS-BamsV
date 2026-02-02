<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pelanggan;

class PelangganIndex extends Component
{
    public function render()
    {
        return view('livewire.pelanggan-index', [
            'pelanggans' => Pelanggan::latest()->get()
        ]);
    }
}
