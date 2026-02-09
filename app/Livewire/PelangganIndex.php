<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Pelanggan;
use Illuminate\Support\Facades\Auth;

class PelangganIndex extends Component
{
    public $showEditModal = false;
    public $showDeleteModal = false;
    
    public $editingId = null;
    public $deletingId = null;
    
    // Form fields (sesuai struktur tabel existing)
    public $nama;
    public $no_hp;
    public $alamat;

    public function mount()
    {
        // Double check - hanya admin yang bisa akses
        if (!Auth::user()->isAdmin()) {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk admin.');
        }
    }

    public function render()
    {
        return view('livewire.pelanggan-index', [
            'pelanggans' => Pelanggan::latest()->get()
        ])->layout('components.layouts.app');
    }

    // 🔹 OPEN EDIT MODAL
    public function edit($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        
        $this->editingId = $id;
        $this->nama = $pelanggan->nama;
        $this->no_hp = $pelanggan->no_hp;
        $this->alamat = $pelanggan->alamat;
        
        $this->showEditModal = true;
    }

    // 🔹 UPDATE PELANGGAN
    public function update()
    {
        $this->validate([
            'nama' => 'required|string|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        $pelanggan = Pelanggan::findOrFail($this->editingId);
        
        $pelanggan->update([
            'nama' => $this->nama,
            'no_hp' => $this->no_hp,
            'alamat' => $this->alamat,
        ]);

        session()->flash('success', 'Data pelanggan berhasil diupdate!');
        
        $this->closeEditModal();
    }

    // 🔹 CLOSE EDIT MODAL
    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->reset(['editingId', 'nama', 'no_hp', 'alamat']);
    }

    // 🔹 OPEN DELETE CONFIRMATION
    public function confirmDelete($id)
    {
        $this->deletingId = $id;
        $this->showDeleteModal = true;
    }

    // 🔹 DELETE PELANGGAN
    public function delete()
    {
        $pelanggan = Pelanggan::findOrFail($this->deletingId);
        $pelanggan->delete();
        
        session()->flash('success', 'Pelanggan berhasil dihapus!');
        
        $this->closeDeleteModal();
    }

    // 🔹 CLOSE DELETE MODAL
    public function closeDeleteModal()
    {
        $this->showDeleteModal = false;
        $this->reset(['deletingId']);
    }
}