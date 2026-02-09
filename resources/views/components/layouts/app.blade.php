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
            <!-- Dashboard - Tampil untuk semua role -->
            <a href="/dashboard" 
               class="block hover:bg-gray-800 p-2 rounded {{ request()->is('dashboard') ? 'bg-gray-800' : '' }}">
                📊 Dashboard
            </a>
            
            <!-- PlayStation - Tampil untuk semua role -->
            <a href="/playstations" 
               class="block hover:bg-gray-800 p-2 rounded {{ request()->is('playstations*') ? 'bg-gray-800' : '' }}">
                🎮 PlayStation
            </a>
            
            <!-- Pelanggan - Hanya untuk Admin -->
            @if(auth()->user()->isAdmin())
                <a href="/pelanggans" 
                   class="block hover:bg-gray-800 p-2 rounded {{ request()->is('pelanggans') ? 'bg-gray-800' : '' }}">
                    👥 Pelanggan
                </a>
            @endif
            
            <!-- Rental PS - Hanya untuk Admin -->
            @if(auth()->user()->isAdmin())
                <a href="/rentals" 
                   class="block hover:bg-gray-800 p-2 rounded {{ request()->is('rentals') ? 'bg-gray-800' : '' }}">
                    📋 Rental PS
                </a>
            @endif

            <!-- History Sewa - Tampil untuk semua role -->
            <a href="/history-sewa" 
               class="block hover:bg-gray-800 p-2 rounded {{ request()->is('history-sewa') ? 'bg-gray-800' : '' }}">
                📜 History Sewa
            </a>
        </nav>

        <div
            x-data="{ open: false }"
            class="mt-auto pt-10 relative"
        >
            <!-- Trigger -->
            <button
                @click="open = !open"
                class="w-full flex items-center justify-between text-sm text-gray-300 hover:text-white"
            >
                <div class="flex flex-col items-start">
                    <span>👤 {{ auth()->user()->name }}</span>
                    <span class="text-xs px-2 py-0.5 rounded {{ auth()->user()->isAdmin() ? 'bg-purple-600' : 'bg-blue-600' }}">
                        {{ ucfirst(auth()->user()->role) }}
                    </span>
                </div>
                <svg class="w-4 h-4 transition-transform"
                     :class="{ 'rotate-180': open }"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <!-- Dropdown -->
            <div
                x-show="open"
                @click.outside="open = false"
                x-transition
                class="absolute bottom-10 left-0 w-full bg-gray-800 rounded-lg shadow-lg overflow-hidden"
            >
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="w-full text-left px-4 py-2 text-sm text-red-400 hover:bg-red-500 hover:text-white"
                    >
                        🚪 Logout
                    </button>
                </form>
            </div>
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