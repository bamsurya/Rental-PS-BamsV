<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PSRent</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-gray-100">

@php
    $cartSidebar = session()->get('cart', []);
@endphp

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-white p-5 flex flex-col">
        <h1 class="text-2xl font-bold mb-8">🎮 PSRent</h1>

        <nav class="space-y-3">
            <a href="/dashboard" class="block hover:bg-gray-800 p-2 rounded">Dashboard</a>
            <a href="/playstations" class="block hover:bg-gray-800 p-2 rounded">PlayStation</a>
            <a href="/pelanggans" class="block hover:bg-gray-800 p-2 rounded">Pelanggan</a>
            <a href="/rentals" class="block hover:bg-gray-800 p-2 rounded">Rental PS</a>
        </nav>

        {{-- KERANJANG DI SIDEBAR --}}
        <div class="mt-6 border-t border-gray-700 pt-4">

            <div class="flex items-center gap-2 font-semibold mb-3">
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-5 h-5"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m12-9l2 9m-5-9v9"/>
                </svg>
                Keranjang
            </div>

            @if(count($cartSidebar) > 0)
    <a href="/checkout"
       class="mt-3 inline-block bg-indigo-600 hover:bg-indigo-700 text-white text-sm px-3 py-2 rounded">
        Checkout
    </a>
@endif


            @if(count($cartSidebar) == 0)
                <div class="text-sm text-gray-400">
                    Keranjang kosong
                </div>
            @else
                <div class="space-y-2 text-sm">
                    @foreach($cartSidebar as $item)
                        <div class="flex justify-between">
                            <span class="truncate">{{ $item['nama'] }}</span>
                            <span>x{{ $item['qty'] }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-auto pt-10 text-sm text-gray-400">
            {{ auth()->user()->name }}
        </div>
    </aside>

    <!-- Content -->
    <main class="flex-1 p-8">
        {{ $slot }}
    </main>

</div>

@livewireScripts
</body>
</html>
