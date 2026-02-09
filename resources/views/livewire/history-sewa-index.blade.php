<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold">📜 History Sewa</h1>
            <p class="text-gray-600 text-sm">
                @if(auth()->user()->isAdmin())
                    Aktivitas rental PlayStation terbaru
                @else
                    Riwayat rental PlayStation Anda
                @endif
            </p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl shadow p-4 mb-6">
        <div class="grid grid-cols-1 {{ auth()->user()->isAdmin() ? 'md:grid-cols-2' : '' }} gap-4">
            
            {{-- Search - Hanya untuk Admin --}}
            @if(auth()->user()->isAdmin())
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        🔍 Cari Penyewa / PlayStation
                    </label>
                    <input 
                        type="text" 
                        wire:model.live.debounce.300ms="search"
                        placeholder="Ketik nama penyewa atau PS..."
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                    >
                </div>
            @endif

            {{-- Filter Status - Untuk Admin dan User --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">
                    🎯 Filter Status
                </label>
                <select 
                    wire:model.live="filterStatus"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500"
                >
                    <option value="all">Semua Status</option>
                    <option value="disewa">Sedang Disewa</option>
                    <option value="dikembalikan">Dikembalikan</option>
                </select>
            </div>

        </div>
    </div>

    {{-- Rental Cards --}}
    <div class="space-y-4">
        @forelse ($rentals as $rental)
            <div class="bg-slate-800 text-white rounded-xl p-5 shadow-lg hover:shadow-xl transition">
                <div class="flex justify-between items-start">
                    
                    {{-- Left Side: Info --}}
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="text-2xl">👤</span>
                            <div>
                                <p class="font-bold text-lg">{{ $rental->nama_penyewa }}</p>
                                <p class="text-sm text-gray-300">
                                    🎮 {{ $rental->playstation->nama_ps ?? '-' }} 
                                    <span class="text-gray-400">({{ $rental->playstation->tipe ?? '-' }})</span>
                                </p>
                            </div>
                        </div>

                        {{-- Details --}}
                        <div class="ml-11 space-y-1 text-sm text-gray-300">
                            <p>📅 Pinjam: <span class="font-semibold">{{ $rental->tanggal_sewa->format('d M Y') }}</span></p>
                            <p>📆 Kembali: <span class="font-semibold">{{ $rental->tanggal_kembali->format('d M Y') }}</span></p>
                            <p>⏱️ Lama Sewa: <span class="font-semibold">{{ $rental->lama_sewa }} hari</span></p>
                            <p>💰 Total: <span class="font-semibold text-green-400">Rp {{ number_format($rental->total_harga) }}</span></p>
                        </div>
                    </div>

                    {{-- Right Side: Status --}}
                    <div class="text-right">
                        @if($rental->status == 'disewa')
                            <span class="inline-block px-4 py-2 bg-yellow-500 text-white rounded-full text-sm font-bold">
                                🔄 Disewa
                            </span>
                        @elseif($rental->status == 'dikembalikan')
                            <span class="inline-block px-4 py-2 bg-green-500 text-white rounded-full text-sm font-bold">
                                ✅ Dikembalikan
                            </span>
                        @else
                            <span class="inline-block px-4 py-2 bg-gray-500 text-white rounded-full text-sm font-bold">
                                {{ ucfirst($rental->status) }}
                            </span>
                        @endif

                        <p class="text-xs text-gray-400 mt-2">
                            {{ $rental->created_at->diffForHumans() }}
                        </p>
                    </div>

                </div>
            </div>
        @empty
            <div class="bg-white rounded-xl p-12 text-center shadow">
                <div class="text-6xl mb-4">📭</div>
                <p class="text-gray-500 text-lg">
                    @if($search && auth()->user()->isAdmin())
                        Tidak ada hasil untuk "{{ $search }}"
                    @else
                        Belum ada transaksi rental
                    @endif
                </p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="mt-6">
        {{ $rentals->links() }}
    </div>

    {{-- Summary Stats --}}
    @if($rentals->total() > 0)
        <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
            
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-xl p-5">
                <p class="text-sm opacity-90">Total Transaksi</p>
                <p class="text-3xl font-bold">{{ $rentals->total() }}</p>
            </div>

            <div class="bg-gradient-to-r from-yellow-500 to-orange-600 text-white rounded-xl p-5">
                <p class="text-sm opacity-90">Sedang Disewa</p>
                <p class="text-3xl font-bold">
                    @if(auth()->user()->isAdmin())
                        {{ \App\Models\Rental::where('status', 'disewa')->count() }}
                    @else
                        {{ \App\Models\Rental::where('status', 'disewa')
                            ->where('pelanggan_id', auth()->user()->pelanggan?->id)
                            ->count() }}
                    @endif
                </p>
            </div>

            <div class="bg-gradient-to-r from-green-500 to-green-600 text-white rounded-xl p-5">
                <p class="text-sm opacity-90">Dikembalikan</p>
                <p class="text-3xl font-bold">
                    @if(auth()->user()->isAdmin())
                        {{ \App\Models\Rental::where('status', 'dikembalikan')->count() }}
                    @else
                        {{ \App\Models\Rental::where('status', 'dikembalikan')
                            ->where('pelanggan_id', auth()->user()->pelanggan?->id)
                            ->count() }}
                    @endif
                </p>
            </div>

        </div>
    @endif

</div>