<div>
    <h1 class="text-2xl font-bold mb-6">Daftar PlayStation</h1>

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

                {{-- BUTTON --}}
                <button
                    wire:click="sewa({{ $ps->id }})"
                    class="mt-auto bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg mt-4"
                    {{ $ps->stok < 1 ? 'disabled' : '' }}
                >
                    Sewa
                </button>
            </div>
        @endforeach
    </div>
</div>
