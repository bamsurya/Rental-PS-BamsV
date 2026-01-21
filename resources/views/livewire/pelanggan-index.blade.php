<div>
    <h1 class="text-2xl font-bold mb-6">Data Pelanggan</h1>

    @if (session()->has('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Form -->
    <div class="bg-white p-6 rounded-xl shadow mb-6 max-w-xl">
        <form wire:submit.prevent="simpan">
            <input wire:model="nama" type="text"
                   placeholder="Nama Pelanggan"
                   class="w-full border rounded p-2 mb-3">

            <input wire:model="no_hp" type="text"
                   placeholder="No HP"
                   class="w-full border rounded p-2 mb-3">

            <textarea wire:model="alamat"
                      placeholder="Alamat"
                      class="w-full border rounded p-2 mb-3"></textarea>

            <button class="bg-indigo-600 text-white px-4 py-2 rounded">
                Simpan
            </button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow p-6">
        <table class="w-full">
            <thead>
                <tr class="text-left border-b">
                    <th>Nama</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pelanggans as $p)
                    <tr class="border-b">
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->no_hp }}</td>
                        <td>{{ $p->alamat }}</td>
                        <td>
                            <button wire:click="hapus({{ $p->id }})"
                                    class="text-red-600">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
