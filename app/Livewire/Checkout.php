<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Playstation;
use App\Models\Rental;
use App\Models\RentalItem;
use Illuminate\Support\Facades\DB;

class Checkout extends Component
{
    public $cart = [];

    public function mount()
    {
        $this->cart = session()->get('cart', []);
    }

    public function render()
    {
        return view('livewire.checkout')
            ->layout('components.layouts.app');
    }

    public function removeItem($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);
        $this->cart = $cart;

        if (count($this->cart) == 0) {
            session()->flash('success', 'Keranjang kosong');
        }

        // supaya sidebar ikut update
        $this->dispatch('cartUpdated');
    }

    public function checkout()
    {
        if (count($this->cart) == 0) {
            session()->flash('error', 'Keranjang kosong');
            return;
        }

        DB::beginTransaction();

        try {

            // 1. buat header rental dulu
            $rental = Rental::create([
                'nama_penyewa'    => auth()->user()->name,
                'tanggal_sewa'    => now(),
                'tanggal_kembali' => now()->addDay(),
                'lama_sewa'       => 1,
                'total_harga'     => 0,
                'status'          => 'disewa'
            ]);

            $grandTotal = 0;

            // 2. simpan item + kurangi stok
            foreach ($this->cart as $item) {

                $ps = Playstation::lockForUpdate()->find($item['id']);

                if (!$ps) {
                    throw new \Exception('Playstation tidak ditemukan');
                }

                if ($ps->stok < $item['qty']) {
                    throw new \Exception('Stok tidak cukup untuk ' . $item['nama']);
                }

                $subtotal = $item['qty'] * $ps->harga_sewa;

                RentalItem::create([
                    'rental_id'      => $rental->id,
                    'playstation_id' => $ps->id,
                    'qty'            => $item['qty'],
                    'harga'          => $ps->harga_sewa,
                    'subtotal'       => $subtotal
                ]);

                // kurangi stok
                $ps->decrement('stok', $item['qty']);

                $grandTotal += $subtotal;
            }

            // 3. update total di header rental
            $rental->update([
                'total_harga' => $grandTotal
            ]);

            // 4. kosongkan cart
            session()->forget('cart');
            $this->cart = [];

            DB::commit();

            session()->flash('success', 'Checkout berhasil');

            return redirect()->to('/rentals');

        } catch (\Throwable $e) {

            DB::rollBack();

            session()->flash('error', $e->getMessage());
        }
    }
}
