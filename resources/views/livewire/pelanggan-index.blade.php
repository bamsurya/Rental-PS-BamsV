<div>
    <h1 class="text-2xl font-bold mb-6">📋 Data Pelanggan</h1>

    {{-- Flash Messages --}}
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6 flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-green-700 hover:text-green-900 font-bold">✖</button>
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 flex items-center justify-between">
            <span>{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900 font-bold">✖</button>
        </div>
    @endif

    <div class="bg-white rounded-xl shadow p-6">
        <table class="w-full">
            <thead>
                <tr class="text-left border-b">
                    <th class="pb-3 font-semibold">Nama</th>
                    <th class="pb-3 font-semibold">No HP</th>
                    <th class="pb-3 font-semibold">Alamat</th>
                    <th class="pb-3 font-semibold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pelanggans as $p)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3">{{ $p->nama }}</td>
                        <td class="py-3">{{ $p->no_hp }}</td>
                        <td class="py-3">{{ $p->alamat }}</td>
                        <td class="py-3">
                            <div class="flex items-center justify-center gap-2">
                                {{-- Edit Button --}}
                                <button 
                                    wire:click="edit({{ $p->id }})"
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm transition"
                                >
                                    ✏️ Edit
                                </button>

                                {{-- Delete Button --}}
                                <button 
                                    wire:click="confirmDelete({{ $p->id }})"
                                    class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm transition"
                                >
                                    🗑️ Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-gray-500">
                            Belum ada data pelanggan
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Summary Card --}}
    @if($pelanggans->count() > 0)
        <div class="mt-6 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-xl p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm opacity-90">Total Pelanggan</p>
                    <p class="text-4xl font-bold">{{ $pelanggans->count() }}</p>
                </div>
                <div class="text-6xl opacity-20">
                    👥
                </div>
            </div>
        </div>
    @endif

    {{-- EDIT MODAL --}}
    @if($showEditModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white w-full max-w-lg rounded-xl shadow-2xl">
                
                {{-- Header --}}
                <div class="bg-blue-500 text-white px-6 py-4 rounded-t-xl flex items-center justify-between">
                    <h3 class="text-xl font-bold">✏️ Edit Data Pelanggan</h3>
                    <button wire:click="closeEditModal" class="text-2xl hover:bg-blue-600 w-8 h-8 rounded-full">
                        ✖
                    </button>
                </div>

                {{-- Body --}}
                <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">
                    
                    {{-- Nama --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nama</label>
                        <input 
                            type="text" 
                            wire:model="nama"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="Nama lengkap"
                        >
                        @error('nama') 
                            <span class="text-red-500 text-xs">{{ $message }}</span> 
                        @enderror
                    </div>

                    {{-- No HP --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">No HP</label>
                        <input 
                            type="text" 
                            wire:model="no_hp"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="08xxxxxxxxxx"
                        >
                        @error('no_hp') 
                            <span class="text-red-500 text-xs">{{ $message }}</span> 
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat</label>
                        <textarea 
                            wire:model="alamat"
                            rows="3"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                            placeholder="Alamat lengkap"
                        ></textarea>
                        @error('alamat') 
                            <span class="text-red-500 text-xs">{{ $message }}</span> 
                        @enderror
                    </div>

                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 bg-gray-50 rounded-b-xl flex justify-end gap-3">
                    <button 
                        wire:click="closeEditModal"
                        class="px-5 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold rounded-lg transition"
                    >
                        Batal
                    </button>
                    <button 
                        wire:click="update"
                        class="px-5 py-2 bg-blue-500 hover:bg-blue-600 text-white font-semibold rounded-lg transition"
                    >
                        💾 Simpan Perubahan
                    </button>
                </div>

            </div>
        </div>
    @endif

    {{-- DELETE CONFIRMATION MODAL --}}
    @if($showDeleteModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white w-full max-w-md rounded-xl shadow-2xl">
                
                {{-- Header --}}
                <div class="bg-red-500 text-white px-6 py-4 rounded-t-xl flex items-center justify-between">
                    <h3 class="text-xl font-bold">⚠️ Konfirmasi Hapus</h3>
                    <button wire:click="closeDeleteModal" class="text-2xl hover:bg-red-600 w-8 h-8 rounded-full">
                        ✖
                    </button>
                </div>

                {{-- Body --}}
                <div class="p-6">
                    <p class="text-gray-700 text-lg">
                        Apakah Anda yakin ingin menghapus pelanggan ini?
                    </p>
                    <p class="text-gray-500 text-sm mt-2">
                        ⚠️ Data pelanggan akan dihapus permanen!
                    </p>
                </div>

                {{-- Footer --}}
                <div class="px-6 py-4 bg-gray-50 rounded-b-xl flex justify-end gap-3">
                    <button 
                        wire:click="closeDeleteModal"
                        class="px-5 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 font-semibold rounded-lg transition"
                    >
                        Batal
                    </button>
                    <button 
                        wire:click="delete"
                        class="px-5 py-2 bg-red-500 hover:bg-red-600 text-white font-semibold rounded-lg transition"
                    >
                        🗑️ Hapus Permanen
                    </button>
                </div>

            </div>
        </div>
    @endif

</div>