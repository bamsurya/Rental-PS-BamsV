<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Playstation;
use App\Models\Rental;

class PlaystationIndex extends Component
{
    public $cart = [];

    public function mount()
    {
        $this->cart = session()->get('cart', []);
    }

    public function render()
    {
        return view('livewire.playstation-index', [
            'playstations' => Playstation::latest()->get()
        ])->layout('components.layouts.app');
    }

    public function addToCart($id)
    {
        $ps = Playstation::findOrFail($id);

        if ($ps->stok < 1) {
            session()->flash('error', 'Stok habis');
            return;
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $cart[$id]['qty']++;
        } else {
            $cart[$id] = [
                'id'    => $ps->id,
                'nama'  => $ps->nama_ps,
                'harga' => $ps->harga_sewa,
                'qty'   => 1
            ];
        }

        session()->put('cart', $cart);
        $this->cart = $cart;

        session()->flash('success', 'Berhasil ditambahkan ke keranjang');
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);
        $this->cart = $cart;
    }

    public function sewa($id)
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
            'nama_penyewa'   => auth()->user()->name,
            'tanggal_sewa'   => now(),
            'tanggal_kembali'=> now()->addDay(),
            'lama_sewa'      => $lama,
            'total_harga'    => $total,
            'status'         => 'disewa'
        ]);

        $ps->decrement('stok');

        session()->flash('success', 'PS berhasil disewa');
    }
}
 