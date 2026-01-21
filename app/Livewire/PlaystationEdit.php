<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Playstation;
use Illuminate\Support\Facades\Storage;

class PlaystationEdit extends Component
{
    use WithFileUploads;

    public $ps;
    public $nama_ps;
    public $tipe;
    public $harga_sewa;
    public $stok;
    public $gambar;

    public function mount($id)
    {
        $this->ps = Playstation::findOrFail($id);
        $this->nama_ps = $this->ps->nama_ps;
        $this->tipe = $this->ps->tipe;
        $this->harga_sewa = $this->ps->harga_sewa;
        $this->stok = $this->ps->stok;
    }

    public function update()
    {
        $path = $this->ps->gambar;

        if ($this->gambar) {
            if ($this->ps->gambar) {
                Storage::disk('public')->delete($this->ps->gambar);
            }
            $path = $this->gambar->store('playstations', 'public');
        }

        $this->ps->update([
            'nama_ps' => $this->nama_ps,
            'tipe' => $this->tipe,
            'harga_sewa' => $this->harga_sewa,
            'stok' => $this->stok,
            'gambar' => $path,
        ]);

        session()->flash('success', 'PlayStation diperbarui');
        return redirect('/playstations');
    }

    public function render()
    {
        return view('livewire.playstation-edit');
    }
}

