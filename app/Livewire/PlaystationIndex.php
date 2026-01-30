<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Playstation;
use App\Models\Rental;

class PlaystationIndex extends Component
{
    // 🔹 TAMBAHAN UNTUK MODAL INFO
    public $selectedPsId = null;
    public $showInfoModal = false;

    public function render()
    {
        return view('livewire.playstation-index', [
            'playstations' => Playstation::latest()->get()
        ])->layout('components.layouts.app');
    }
    public function getSelectedPsProperty()
    {
    return $this->selectedPsId
        ? Playstation::find($this->selectedPsId)
        : null;
    }

    // 🔹 SEWA PS
    public function sewa($id)
    {
        $ps = Playstation::findOrFail($id);

        if ($ps->stok < 1) {
            session()->flash('error', 'Stok habis');
            return;
        }

        $lama = 1; // default 1 hari
        $total = $lama * $ps->harga_sewa;

        Rental::create([
            'playstation_id' => $ps->id,
            'nama_penyewa' => auth()->user()->name,
            'tanggal_sewa' => now(),
            'tanggal_kembali' => now()->addDay(),
            'lama_sewa' => $lama,
            'total_harga' => $total,
            'status' => 'disewa'
        ]);

        $ps->decrement('stok');

        session()->flash('success', 'PS berhasil disewa');
    }

    // 🔹 BUKA MODAL INFO
    public function showInfo($id)
{
    $this->selectedPsId = $id;
    $this->showInfoModal = true;
}
    // 🔹 TUTUP MODAL INFO
    public function closeInfo()
{
    $this->showInfoModal = false;
    $this->selectedPsId = null;
}
}
