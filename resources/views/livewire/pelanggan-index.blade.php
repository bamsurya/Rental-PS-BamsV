<div>
    <h1 class="text-2xl font-bold mb-6">📋 Data Pelanggan</h1>

    <div class="bg-white rounded-xl shadow p-6">
        <table class="w-full">
            <thead>
                <tr class="text-left border-b">
                    <th>Nama</th>
                    <th>No HP</th>
                    <th>Alamat</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pelanggans as $p)
                    <tr class="border-b">
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->no_hp }}</td>
                        <td>{{ $p->alamat }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
