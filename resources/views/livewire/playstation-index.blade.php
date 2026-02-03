<div>
    {{-- HEADER WITH CART BUTTON --}}
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Daftar PlayStation</h1>

        {{-- CART BUTTON --}}
        <button 
            wire:click="toggleCart"
            class="relative bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span>Keranjang</span>
            @if($this->cartCount > 0)
                <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full h-6 w-6 flex items-center justify-center">
                    {{ $this->cartCount }}
                </span>
            @endif
        </button>
    </div>

    @if (session()->has('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- GRID --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach($playstations as $ps)
            <div class="bg-white rounded-2xl shadow p-4 flex flex-col">
                
                <img
                    src="{{ $ps->gambar 
                        ? asset('storage/'.$ps->gambar) 
                        : 'https://via.placeholder.com/300x200' }}"
                    class="h-40 w-full object-cover rounded-lg mb-3"
                >

                <h3 class="font-bold text-lg">{{ $ps->nama_ps }}</h3>
                <p class="text-sm text-gray-500">{{ $ps->tipe }}</p>

                <p class="mt-2">
                    <span class="font-semibold">Harga:</span>
                    <span class="text-green-600">
                        Rp {{ number_format($ps->harga_sewa) }} / hari
                    </span>
                </p>

                <p class="mt-1">
                    <span class="font-semibold">Stok:</span>
                    <span class="{{ $ps->stok > 0 ? 'text-green-600' : 'text-red-600' }}">
                        {{ $ps->stok }}
                    </span>
                </p>

                {{-- BUTTONS --}}
                <div class="mt-auto mt-4 space-y-2">
                    
                    {{-- Row 1: Sewa & Info --}}
                    <div class="flex gap-2">
                        <button
                            wire:click="openRules({{ $ps->id }})"
                            class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed transition"
                            {{ $ps->stok < 1 ? 'disabled' : '' }}
                        >
                            Sewa
                        </button>

                        <button
                            wire:click="showInfo({{ $ps->id }})"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg transition"
                        >
                            Info
                        </button>
                    </div>

                    {{-- Row 2: Tambah ke Keranjang --}}
                    <button
                        wire:click="addToCart({{ $ps->id }})"
                        class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed transition flex items-center justify-center gap-2"
                        {{ $ps->stok < 1 ? 'disabled' : '' }}
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah ke Keranjang
                    </button>
                </div>
            </div>
        @endforeach
    </div>

    @php
        $selectedPs = $playstations->firstWhere('id', $selectedPsId);
    @endphp

    {{-- INFO MODAL --}}
    @if ($showInfoModal && $selectedPs)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white w-full max-w-md rounded-xl p-6 relative">

                <button wire:click="closeInfo"
                    class="absolute top-3 right-3 text-gray-500 hover:text-black">
                    ✖
                </button>

                <h2 class="text-xl font-bold mb-2">
                    🎮 {{ $selectedPs->nama_ps }}
                </h2>

                <p class="text-sm">Tipe: {{ $selectedPs->tipe }}</p>
                <p class="text-sm">Harga: Rp {{ number_format($selectedPs->harga_sewa) }}</p>
                <p class="text-sm mb-3">Stok: {{ $selectedPs->stok }}</p>

                <hr class="my-3">

                <h3 class="font-semibold mb-2">🎮 Game Terinstal</h3>

                @if ($selectedPs->games)
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach (explode(',', $selectedPs->games) as $game)
                            <li>{{ trim($game) }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="text-sm text-gray-500">Belum ada game</p>
                @endif

            </div>
        </div>
    @endif

    {{-- RULES MODAL --}}
    @if($showRulesModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-white w-full max-w-md rounded-xl p-6">

                <h2 class="text-xl font-bold mb-3">📜 Rules & Provision</h2>

                <div class="text-sm text-gray-700 space-y-2 max-h-48 overflow-y-auto">
                    <p>1. PlayStation harus dikembalikan dalam kondisi baik.</p>
                    <p>2. Kerusakan akibat kelalaian menjadi tanggung jawab penyewa.</p>
                    <p>3. Keterlambatan dikenakan denda.</p>
                    <p>4. Dilarang memodifikasi perangkat.</p>
                </div>

                <div class="mt-4 flex items-center gap-2">
                    <input 
                        type="checkbox" 
                        wire:model.live="acceptRules"
                        id="acceptRules"
                        class="w-4 h-4 text-indigo-600 cursor-pointer"
                    >
                    <label for="acceptRules" class="text-sm cursor-pointer">
                        I accept the rules and provision
                    </label>
                </div>

                <div class="mt-5 flex justify-end gap-2">
                    <button
                        wire:click="$set('showRulesModal', false)"
                        class="px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded-lg transition"
                    >
                        Batal
                    </button>

                    <button
                        wire:click="confirmSewa"
                        @disabled(!$acceptRules)
                        class="px-4 py-2 rounded-lg text-white transition disabled:bg-indigo-300 disabled:cursor-not-allowed bg-indigo-600 hover:bg-indigo-700"
                    >
                        Konfirmasi Sewa
                    </button>
                </div>

            </div>
        </div>
    @endif

    {{-- 🛒 CART SIDEBAR --}}
    @if($showCartSidebar)
        <div class="fixed inset-0 bg-black/50 z-50" wire:click="toggleCart"></div>
        
        <div class="fixed right-0 top-0 h-full w-96 bg-white shadow-2xl z-50 flex flex-col">
            
            {{-- HEADER --}}
            <div class="bg-indigo-600 text-white p-4 flex justify-between items-center">
                <h2 class="text-xl font-bold flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Keranjang ({{ $this->cartCount }})
                </h2>
                <button wire:click="toggleCart" class="text-2xl hover:bg-indigo-700 w-8 h-8 rounded-full">
                    ✖
                </button>
            </div>

            {{-- CART ITEMS --}}
            <div class="flex-1 overflow-y-auto p-4 space-y-4">
                @forelse($cart as $id => $item)
                    <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                        
                        {{-- Image & Info --}}
                        <div class="flex gap-3 mb-3">
                            <img 
                                src="{{ $item['gambar'] ? asset('storage/'.$item['gambar']) : 'https://via.placeholder.com/80x60' }}" 
                                class="w-20 h-16 object-cover rounded"
                            >
                            <div class="flex-1">
                                <h3 class="font-bold text-sm">{{ $item['nama_ps'] }}</h3>
                                <p class="text-xs text-gray-500">{{ $item['tipe'] }}</p>
                                <p class="text-sm text-green-600 font-semibold mt-1">
                                    Rp {{ number_format($item['harga_sewa']) }} / hari
                                </p>
                            </div>
                        </div>

                        {{-- Quantity Controls --}}
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-sm font-semibold">Jumlah Unit:</span>
                            <div class="flex items-center gap-1">
                                <button 
                                    wire:click="decreaseQuantity({{ $id }})"
                                    class="bg-gray-300 hover:bg-gray-400 w-7 h-7 rounded flex items-center justify-center text-lg font-bold"
                                >
                                    -
                                </button>
                                <span class="w-10 text-center font-bold">{{ $item['quantity'] }}</span>
                                <button 
                                    wire:click="increaseQuantity({{ $id }})"
                                    class="bg-gray-300 hover:bg-gray-400 w-7 h-7 rounded flex items-center justify-center text-lg font-bold"
                                >
                                    +
                                </button>
                            </div>
                        </div>

                        {{-- Rental Days --}}
                        <div class="flex items-center gap-2 mb-2">
                            <span class="text-sm font-semibold">Lama Sewa:</span>
                            <input 
                                type="number" 
                                min="1" 
                                value="{{ $item['lama_sewa'] }}"
                                wire:change="updateRentalDays({{ $id }}, $event.target.value)"
                                class="w-16 px-2 py-1 border border-gray-300 rounded text-sm text-center"
                            >
                            <span class="text-sm text-gray-600">hari</span>
                        </div>

                        {{-- Subtotal --}}
                        <div class="flex justify-between items-center pt-2 border-t border-gray-300">
                            <span class="text-sm font-semibold">Subtotal:</span>
                            <span class="text-green-600 font-bold">
                                Rp {{ number_format($item['harga_sewa'] * $item['quantity'] * $item['lama_sewa']) }}
                            </span>
                        </div>

                        {{-- Remove Button --}}
                        <button 
                            wire:click="removeFromCart({{ $id }})"
                            class="mt-2 w-full bg-red-500 hover:bg-red-600 text-white text-sm py-1 rounded transition"
                        >
                            Hapus
                        </button>
                    </div>
                @empty
                    <div class="text-center py-12 text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <p>Keranjang kosong</p>
                    </div>
                @endforelse
            </div>

            {{-- FOOTER --}}
            @if(!empty($cart))
                <div class="border-t border-gray-300 p-4 bg-gray-50">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-lg font-bold">Total:</span>
                        <span class="text-2xl font-bold text-green-600">
                            Rp {{ number_format($this->cartTotal) }}
                        </span>
                    </div>
                    <button 
                        wire:click="checkout"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-lg font-bold transition"
                    >
                        Checkout Semua
                    </button>
                </div>
            @endif

        </div>
    @endif

</div>