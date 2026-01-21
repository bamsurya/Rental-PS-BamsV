<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pelanggan;

class PelangganIndex extends Component
{
    public $nama, $no_hp, $alamat;

    protected $rules = [
        'nama' => 'required',
        'no_hp' => 'required',
        'alamat' => 'nullable'
    ];

    public function simpan()
    {
        $this->validate();

        Pelanggan::create([
            'nama' => $this->nama,
            'no_hp' => $this->no_hp,
            'alamat' => $this->alamat
        ]);

        $this->reset();
        session()->flash('success', 'Pelanggan berhasil ditambahkan');
    }

    public function hapus($id)
    {
        Pelanggan::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.pelanggan-index', [
            'pelanggans' => Pelanggan::latest()->get()
        ]);
    }
}
