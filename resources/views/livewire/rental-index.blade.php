<div>
    <h1 class="text-2xl font-bold mb-6">Daftar Rental PS</h1>

    <div class="space-y-4">
        @foreach($rentals as $rental)
            <div class="bg-white rounded-xl p-6 shadow flex justify-between items-center">

                <div>
                    <h3 class="font-bold text-gray-900">{{ $rental->playstation->nama_ps }}</h3>
                    <p class="text-sm text-gray-500">👤 {{ $rental->nama_penyewa }}</p>
                    <p class="text-sm text-gray-500">
                        {{ $rental->lama_sewa }} hari
                    </p>
                </div>

                <div class="text-right">
                    <p class="font-semibold text-green-600">
                        Rp {{ number_format($rental->total_harga) }}
                    </p>

                    @if($rental->status === 'disewa')
                        <span class="inline-block px-3 py-1 bg-orange-100 text-orange-600 rounded-full text-sm font-bold mt-2">
                            DISEWA
                        </span>
                    @else
                        <span class="inline-block px-3 py-1 bg-green-100 text-green-600 rounded-full text-sm font-bold mt-2">
                            KEMBALI
                        </span>
                    @endif

                    {{-- Tombol Kembalikan --}}
                    @if($rental->status === 'disewa')
                        <button 
                            wire:click="kembalikan({{ $rental->id }})"
                            class="mt-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm transition"
                        >
                            Kembalikan
                        </button>
                    @endif
                </div>

            </div>
        @endforeach

        @if($rentals->isEmpty())
            <div class="bg-white rounded-xl p-8 shadow text-center">
                <p class="text-gray-500">Belum ada data rental</p>
            </div>
        @endif
    </div>
</div>