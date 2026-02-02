<div>
    <h1 class="text-2xl font-bold mb-6 flex items-center justify-between">
        <span>Daftar PlayStation</span>

        {{-- ICON CART --}}
        <div class="relative">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="w-7 h-7 text-gray-700"
                 fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9m-5-9v9"/>
            </svg>

            @if(count($cart) > 0)
                <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs rounded-full px-2">
                    {{ count($cart) }}
                </span>
            @endif
        </div>
    </h1>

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

                <div class="mt-auto space-y-2 mt-4">
                    <button
                        wire:click="addToCart({{ $ps->id }})"
                        class="w-full bg-yellow-500 hover:bg-yellow-600 text-white py-2 rounded-lg"
                        {{ $ps->stok < 1 ? 'disabled' : '' }}
                    >
                        Add to Cart
                    </button>

                    <button
                        wire:click="sewa({{ $ps->id }})"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg"
                        {{ $ps->stok < 1 ? 'disabled' : '' }}
                    >
                        Sewa
                    </button>
                </div>
            </div>
        @endforeach
    </div>
</div>
