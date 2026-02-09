<div>
    <h1 class="text-2xl font-bold mb-2">Dashboard</h1>
    <p class="text-gray-600 mb-6">
        Selamat datang di rental PlayStation 🎮
    </p>

    <!-- STAT CARD -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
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

    {{-- Quick Info --}}
    <div class="mt-8 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-xl p-6">
        <h3 class="text-xl font-bold mb-2">💡 Info</h3>
        <p class="text-sm opacity-90">
            Lihat aktivitas rental terbaru mu di menu <strong>"History Sewa"</strong> 
            atau  lihat PlayStation Anda di menu <strong>"PlayStation"</strong>
        </p>
    </div>

    {{-- Quick Stats Grid --}}
    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
        
        {{-- Recent Activity Summary --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="font-bold text-lg mb-3">📊 Statistik Cepat</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Total Rental Aktif:</span>
                    <span class="font-semibold">{{ $psDisewa }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">PlayStation Tersedia:</span>
                    <span class="font-semibold">{{ $stokTersedia }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Total PlayStation:</span>
                    <span class="font-semibold">{{ $totalPs }}</span>
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h3 class="font-bold text-lg mb-3">⚡ Aksi Cepat</h3>
            <div class="space-y-2">
                <a href="/playstations" class="block bg-indigo-500 hover:bg-indigo-600 text-white text-center py-2 rounded-lg transition">
                    🎮 Lihat PlayStation
                </a>
                <a href="/history-sewa" class="block bg-purple-500 hover:bg-purple-600 text-white text-center py-2 rounded-lg transition">
                    📜 History Sewa
                </a>
                <a href="/pelanggans" class="block bg-blue-500 hover:bg-blue-600 text-white text-center py-2 rounded-lg transition">
                    👥 Data Pelanggan
                </a>
            </div>
        </div>

    </div>
</div>