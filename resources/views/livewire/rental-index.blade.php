<x-app-layout>

<h1 class="text-2xl font-bold mb-6">Daftar Rental PS</h1>

<div class="space-y-4">
@foreach($rentals as $rental)
<div class="bg-white rounded-xl p-6 shadow flex justify-between items-center">

    <div>
        <h3 class="font-bold">{{ $rental->playstation->nama_ps }}</h3>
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
            <span class="text-orange-500 font-bold">DISEWA</span>
        @else
            <span class="text-green-600 font-bold">KEMBALI</span>
        @endif
    </div>

</div>
@endforeach
</div>

</x-app-layout>

