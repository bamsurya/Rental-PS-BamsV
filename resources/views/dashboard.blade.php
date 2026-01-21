<x-app-layout>

<h1 class="text-2xl font-bold mb-6">Dashboard</h1>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-indigo-600 text-white p-6 rounded-xl">
        <p>Total PlayStation</p>
        <h2 class="text-3xl font-bold">{{ $totalPs }}</h2>
    </div>

    <div class="bg-orange-500 text-white p-6 rounded-xl">
        <p>Sedang Disewa</p>
        <h2 class="text-3xl font-bold">{{ $psDisewa }}</h2>
    </div>

    <div class="bg-green-600 text-white p-6 rounded-xl">
        <p>Stok Tersedia</p>
        <h2 class="text-3xl font-bold">{{ $psTersedia }}</h2>
    </div>
</div>

</x-app-layout>
