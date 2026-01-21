<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Playstation;

class PlaystationCreate extends Component
{
    use WithFileUploads;

    public $nama_ps;
    public $tipe;
    public $harga_sewa;
    public $stok;
    public $gambar;

    protected $rules = [
        'nama_ps' => 'required',
        'tipe' => 'required',
        'harga_sewa' => 'required|numeric',
        'stok' => 'required|numeric',
        'gambar' => 'nullable|image|max:2048'
    ];

    public function simpan()
    {
        $this->validate();

        $path = null;

        if ($this->gambar) {
            $path = $this->gambar->store('playstations', 'public');
        }

        Playstation::create([
            'nama_ps' => $this->nama_ps,
            'tipe' => $this->tipe,
            'harga_sewa' => $this->harga_sewa,
            'stok' => $this->stok,
            'gambar' => $path
        ]);

        session()->flash('success', 'PlayStation berhasil ditambahkan');

        return redirect()->to('/playstations');
    }

    public function render()
    {
        return view('livewire.playstation-create');
    }
}
