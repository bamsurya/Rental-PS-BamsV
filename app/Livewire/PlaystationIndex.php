<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Playstation;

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

            // ❗ cegah qty melebihi stok
            if ($cart[$id]['qty'] >= $ps->stok) {
                session()->flash('error', 'Qty melebihi stok');
                return;
            }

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
}