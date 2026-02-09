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

    // 🛒 CART FEATURES
    public $showCartSidebar = false;
    public $cart = [];

    public function mount()
    {
        // Load cart from session
        $this->cart = session()->get('cart', []);
    }

    public function render()
    {
        return view('livewire.playstation-index', [
            'playstations' => Playstation::latest()->get()
        ])->layout('components.layouts.app');
    }

    // 🛒 ADD TO CART
    public function addToCart($id)
    {
        $ps = Playstation::findOrFail($id);

        if ($ps->stok < 1) {
            session()->flash('error', 'Stok habis');
            return;
        }

        // Check if already in cart
        if (isset($this->cart[$id])) {
            // Check stock availability
            if ($this->cart[$id]['quantity'] >= $ps->stok) {
                session()->flash('error', 'Stok tidak mencukupi');
                return;
            }
            $this->cart[$id]['quantity']++;
        } else {
            $this->cart[$id] = [
                'id' => $ps->id,
                'nama_ps' => $ps->nama_ps,
                'tipe' => $ps->tipe,
                'harga_sewa' => $ps->harga_sewa,
                'gambar' => $ps->gambar,
                'quantity' => 1,
                'lama_sewa' => 1, // default 1 hari
            ];
        }

        $this->saveCart();
        session()->flash('success', 'Ditambahkan ke keranjang');
    }

    // 🛒 INCREASE QUANTITY
    public function increaseQuantity($id)
    {
        $ps = Playstation::findOrFail($id);
        
        if ($this->cart[$id]['quantity'] >= $ps->stok) {
            session()->flash('error', 'Stok tidak mencukupi');
            return;
        }

        $this->cart[$id]['quantity']++;
        $this->saveCart();
    }

    // 🛒 DECREASE QUANTITY
    public function decreaseQuantity($id)
    {
        if ($this->cart[$id]['quantity'] > 1) {
            $this->cart[$id]['quantity']--;
            $this->saveCart();
        }
    }

    // 🛒 REMOVE FROM CART
    public function removeFromCart($id)
    {
        unset($this->cart[$id]);
        $this->saveCart();
        session()->flash('success', 'Item dihapus dari keranjang');
    }

    // 🛒 UPDATE RENTAL DAYS - FIXED!
    public function updateRentalDays($id, $days)
    {
        // ✅ FIX: Convert string to integer
        $days = (int) $days;
        
        if ($days >= 1) {
            $this->cart[$id]['lama_sewa'] = $days;
            $this->saveCart();
        }
    }

    // 🛒 SAVE CART TO SESSION
    protected function saveCart()
    {
        session()->put('cart', $this->cart);
    }

    // 🛒 GET CART TOTAL
    public function getCartTotalProperty()
    {
        $total = 0;
        foreach ($this->cart as $item) {
            $total += $item['harga_sewa'] * $item['quantity'] * $item['lama_sewa'];
        }
        return $total;
    }

    // 🛒 GET CART COUNT
    public function getCartCountProperty()
    {
        return count($this->cart);
    }

    // 🛒 TOGGLE CART SIDEBAR
    public function toggleCart()
    {
        $this->showCartSidebar = !$this->showCartSidebar;
    }

    // 🛒 CHECKOUT ALL ITEMS IN CART - FIXED!
    public function checkout()
    {
        if (empty($this->cart)) {
            session()->flash('error', 'Keranjang kosong');
            return;
        }

        foreach ($this->cart as $item) {
            $ps = Playstation::findOrFail($item['id']);

            // Check stock
            if ($ps->stok < $item['quantity']) {
                session()->flash('error', "Stok {$ps->nama_ps} tidak mencukupi");
                return;
            }

            // ✅ FIX: Convert to integer before use
            $lamaSewa = (int) $item['lama_sewa'];
            $hargaSewa = (int) $item['harga_sewa'];
            $quantity = (int) $item['quantity'];

            // Create rental for each quantity
            for ($i = 0; $i < $quantity; $i++) {
                Rental::create([
                    'playstation_id' => $ps->id,
                    'nama_penyewa' => auth()->user()->name,
                    'tanggal_sewa' => now(),
                    'tanggal_kembali' => now()->addDays($lamaSewa), // ✅ Now it's integer
                    'lama_sewa' => $lamaSewa,
                    'total_harga' => $hargaSewa * $lamaSewa,
                    'status' => 'disewa'
                ]);
            }

            // Decrease stock
            $ps->decrement('stok', $quantity);
        }

        // Clear cart
        $this->cart = [];
        $this->saveCart();
        $this->showCartSidebar = false;

        session()->flash('success', 'Semua item berhasil disewa!');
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

    // 🔹 LOGIC SEWA ASLI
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