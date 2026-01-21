<div>
    <h1 class="text-2xl font-bold mb-2">Dashboard</h1>
    <p class="text-gray-600 mb-6">
        Selamat datang di sistem rental PlayStation 🎮
    </p>

    <!-- STAT CARD -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-blue-100 p-6 rounded-xl shadow">
            <p class="text-sm text-gray-600">Total PlayStation</p>
            <h2 class="text-3xl font-bold">{{ $totalPs }}</h2>
        </div>

        <div class="bg-orange-100 p-6 rounded-xl shadow">
            <p class="text-sm text-gray-600">PS Sedang Disewa</p>
            <h2 class="text-3xl font-bold">{{ $psDisewa }}</h2>
        </div>

        <div class="bg-green-100 p-6 rounded-xl shadow">
            <p class="text-sm text-gray-600">Stok Tersedia</p>
            <h2 class="text-3xl font-bold">{{ $stokTersedia }}</h2>
        </div>
    </div>

    <!-- AKTIVITAS RENTAL -->
    <div>
        <h2 class="text-xl font-bold mb-4">Aktivitas Rental Terbaru</h2>

        @forelse ($rentals as $rental)
            <div class="bg-slate-800 text-white rounded-xl p-5 mb-4 flex justify-between">
                <div>
                    <p class="font-bold">{{ $rental->nama_penyewa }}</p>
                    <p class="text-sm text-gray-300">
                        {{ $rental->playstation->nama_ps ?? '-' }}
                    </p>

                    <span class="text-sm
                        {{ $rental->status == 'dikembalikan'
                            ? 'text-green-400'
                            : 'text-yellow-400' }}">
                        {{ ucfirst($rental->status) }}
                    </span>
                </div>

                <div class="text-sm text-gray-300 text-right">
                    <p>Pinjam: {{ $rental->tanggal_sewa->format('d M Y') }}</p>
                    <p>Kembali: {{ $rental->tanggal_kembali->format('d M Y') }}</p>
                </div>
            </div>
        @empty
            <p class="text-gray-500">Belum ada transaksi rental.</p>
        @endforelse
    </div>
</div>
