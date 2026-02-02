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

        {{-- KERANJANG (LIVEWIRE) --}}
        <livewire:cart-sidebar />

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
