<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $password = '';

    /**
     * Confirm the current user's password.
     */
    public function confirmPassword(): void
    {
        $this->validate([
            'password' => ['required', 'string'],
        ]);

        if (! Auth::guard('web')->validate([
            'email' => Auth::user()->email,
            'password' => $this->password,
        ])) {
            throw ValidationException::withMessages([
                'password' => __('auth.password'),
            ]);
        }

        session(['auth.password_confirmed_at' => time()]);

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-indigo-600 via-purple-600 to-pink-500 px-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        <!-- Header -->
        <div class="text-center mb-6">
            <div class="text-3xl mb-2">🔐</div>
            <h2 class="text-2xl font-bold text-gray-800">
                Konfirmasi Password
            </h2>
            <p class="text-sm text-gray-500 mt-2">
                Ini area aman 🔒 <br>
                masukin password dulu ya sebelum lanjut 😄
            </p>
        </div>

        <!-- Form -->
        <form wire:submit="confirmPassword" class="space-y-4">

            <div>
                <x-input-label for="password" value="Password" />
                <x-text-input
                    wire:model="password"
                    id="password"
                    type="password"
                    class="mt-1 block w-full rounded-lg"
                    required
                    autocomplete="current-password"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <button
                type="submit"
                class="w-full mt-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition"
            >
                ✅ Konfirmasi & Lanjutkan
            </button>
        </form>

        <!-- Footer -->
        <div class="text-center text-sm text-gray-500 mt-6">
            Bukan kamu?
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="text-red-500 font-medium hover:underline">
                Logout
            </a>

            <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                @csrf
            </form>
        </div>

    </div>
</div>
