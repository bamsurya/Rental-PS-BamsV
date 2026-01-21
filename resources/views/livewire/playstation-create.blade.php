<div class="max-w-xl bg-white p-6 rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-4">Tambah PlayStation</h1>

    @if (session()->has('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit.prevent="simpan">
        <input wire:model="nama_ps" type="text" placeholder="Nama PS"
               class="w-full border rounded p-2 mb-3">

        <input wire:model="tipe" type="text" placeholder="Tipe PS"
               class="w-full border rounded p-2 mb-3">

        <input wire:model="harga_sewa" type="number" placeholder="Harga Sewa"
               class="w-full border rounded p-2 mb-3">

        <input wire:model="stok" type="number" placeholder="Stok"
               class="w-full border rounded p-2 mb-3">

        <!-- UPLOAD GAMBAR -->
        <input wire:model="gambar" type="file"
               class="w-full border rounded p-2 mb-3">

        {{-- Preview --}}
        @if ($gambar)
            <img src="{{ $gambar->temporaryUrl() }}"
                 class="h-40 rounded mb-3">
        @endif

        <button class="bg-indigo-600 text-white px-4 py-2 rounded">
            Simpan
        </button>
    </form>
</div>
