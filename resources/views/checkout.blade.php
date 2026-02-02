<div>
    <h1 class="text-2xl font-bold mb-6">Checkout</h1>

    @if (session()->has('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if(count($cart) == 0)
        <div class="text-gray-500">
            Keranjang kosong.
        </div>
    @else

        <div class="bg-white rounded-xl shadow p-4 mb-4">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2">Nama</th>
                        <th>Qty</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; @endphp

                    @foreach($cart as $item)
                        @php
                            $subtotal = $item['qty'] * $item['harga'];
                            $total += $subtotal;
                        @endphp

                        <tr class="border-b">
                            <td class="py-2">
                                {{ $item['nama'] }}
                            </td>

                            <td class="text-center">
                                {{ $item['qty'] }}
                            </td>

                            <td class="text-right">
                                Rp {{ number_format($subtotal) }}
                            </td>

                            <td class="text-right">
                                <button
                                    wire:click="removeItem({{ $item['id'] }})"
                                    class="text-red-600 hover:underline text-sm"
                                >
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-right font-semibold mt-4">
                Total : Rp {{ number_format($total) }}
            </div>
        </div>

        <button
            wire:click="checkout"
            class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg"
        >
            Proses Checkout
        </button>

    @endif
</div>
