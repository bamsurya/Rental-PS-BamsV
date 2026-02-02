<?php

namespace App\Livewire;

use Livewire\Component;

class CartSidebar extends Component
{
    public $cart = [];

    protected $listeners = [
        'cartUpdated' => 'refreshCart'
    ];

    public function mount()
    {
        $this->refreshCart();
    }

    public function refreshCart()
    {
        $this->cart = session()->get('cart', []);
    }

    public function removeItem($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        session()->put('cart', $cart);

        $this->cart = $cart;

        $this->dispatch('cartUpdated');
    }

    public function render()
    {
        return view('livewire.cart-sidebar');
    }
}
