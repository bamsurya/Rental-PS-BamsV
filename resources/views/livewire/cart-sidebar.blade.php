<div class="mt-6 border-t border-gray-700 pt-4">

    <div class="flex items-center gap-2 font-semibold mb-3 text-white">
        <svg xmlns="http://www.w3.org/2000/svg"
             class="w-5 h-5"
             fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9m-5-9v9"/>
        </svg>
        Keranjang
    </div>

    @if(count($cart) == 0)
        <div class="text-sm text-gray-400">
            Keranjang kosong
        </div>
    @else
        <div class="space-y-2 text-sm text-gray-200">
            @foreach($cart as $item)
                <div class="flex justify-between items-center gap-2">
                    <div class="truncate">
                        {{ $item['nama'] }}
                        <span class="text-gray-400">x{{ $item['qty'] }}</span>
                    </div>

                    <button
                        wire:click="removeItem({{ $item['id'] }})"
                        class="text-red-400 hover:text-red-500 text-xs"
                        title="Hapus"
                    >
                        ✕
                    </button>
                </div>
            @endforeach
        </div>

        <a href="/checkout"
           class="mt-3 inline-block bg-indigo-600 hover:bg-indigo-700 text-white text-xs px-3 py-2 rounded">
            Checkout
        </a>
    @endif

</div>
