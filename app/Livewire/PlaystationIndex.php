<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Playstation;
use App\Models\Rental;

class PlaystationIndex extends Component
{
    public $selectedPsId = null;
    public $showInfoModal = false;

    public $showRulesModal = false;
    public $selectedSewaId = null;
    public $acceptRules = false;

    public function render()
    {
        return view('livewire.playstation-index', [
            'playstations' => Playstation::latest()->get()
        ])->layout('components.layouts.app');
    }

    // 🔹 BUKA RULES
    public function openRules($id)
    {
        $this->selectedSewaId = $id;
        $this->acceptRules = false;
        $this->showRulesModal = true;
    }

    // 🔹 KONFIRMASI SETELAH RULES
    public function confirmSewa()
    {
        if (!$this->acceptRules) {
            return;
        }

        $this->processSewa($this->selectedSewaId);

        $this->reset(['showRulesModal', 'selectedSewaId', 'acceptRules']);
    }

    // 🔹 LOGIC SEWA ASLI (PRIVATE)
    protected function processSewa($id)
    {
        $ps = Playstation::findOrFail($id);

        if ($ps->stok < 1) {
            session()->flash('error', 'Stok habis');
            return;
        }

        $lama = 1;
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

    // 🔹 INFO MODAL
    public function showInfo($id)
    {
        $this->selectedPsId = $id;
        $this->showInfoModal = true;
    }

    public function closeInfo()
    {
        $this->reset(['showInfoModal', 'selectedPsId']);
    }
}
