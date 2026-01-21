<div class="max-w-xl bg-white p-6 rounded-xl shadow">
    <h1 class="text-2xl font-bold mb-4">Edit PlayStation</h1>

    <form wire:submit.prevent="update">
        <input wire:model="nama_ps" class="w-full border p-2 mb-3">
        <input wire:model="tipe" class="w-full border p-2 mb-3">
        <input wire:model="harga_sewa" type="number" class="w-full border p-2 mb-3">
        <input wire:model="stok" type="number" class="w-full border p-2 mb-3">

        <input type="file" wire:model="gambar" class="mb-3">

        @if ($ps->gambar)
            <img src="{{ asset('storage/'.$ps->gambar) }}" class="h-32 mb-3">
        @endif

        <button class="bg-indigo-600 text-white px-4 py-2 rounded">
            Update
        </button>
    </form>
</div>
