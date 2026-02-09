<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Rental;
use Livewire\WithPagination;

class HistorySewaIndex extends Component
{
    use WithPagination;

    public $filterStatus = 'all'; // all, disewa, dikembalikan
    public $search = '';

    protected $queryString = ['filterStatus', 'search'];

    public function render()
    {
        $query = Rental::with('playstation')
            ->latest('tanggal_sewa');

        // 🔹 Jika user biasa, hanya tampilkan rental mereka sendiri
        if (auth()->user()->isUser()) {
            $pelanggan = auth()->user()->pelanggan;
            
            if ($pelanggan) {
                $query->where('pelanggan_id', $pelanggan->id);
            } else {
                // Jika user belum punya data pelanggan, tampilkan kosong
                $query->whereNull('id');
            }
        }

        // 🔹 Filter by status (untuk admin dan user)
        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        // 🔹 Search - HANYA untuk Admin
        if (auth()->user()->isAdmin() && $this->search) {
            $query->where(function($q) {
                $q->where('nama_penyewa', 'like', '%' . $this->search . '%')
                  ->orWhereHas('playstation', function($q2) {
                      $q2->where('nama_ps', 'like', '%' . $this->search . '%');
                  });
            });
        }

        return view('livewire.history-sewa-index', [
            'rentals' => $query->paginate(10)
        ])->layout('components.layouts.app');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFilterStatus()
    {
        $this->resetPage();
    }
}