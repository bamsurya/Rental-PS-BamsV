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
<div class="mt-auto mt-4 flex gap-2">

    {{-- Sewa --}}
    <button
        wire:click="sewa({{ $ps->id }})"
        class="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white py-2 rounded-lg disabled:opacity-50 disabled:cursor-not-allowed"
        {{ $ps->stok < 1 ? 'disabled' : '' }}
    >
        Sewa
    </button>

    {{-- Info --}}
    <button
    wire:click="showInfo({{ $ps->id }})"
    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded"
>    Info
    </button>
</div>
            </div>
        @endforeach
    </div>
    @php
    $selectedPs = $playstations->firstWhere('id', $selectedPsId);
@endphp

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
</div>
