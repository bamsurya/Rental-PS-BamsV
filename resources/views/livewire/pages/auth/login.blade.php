<?php

use App\Livewire\Forms\LoginForm;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public LoginForm $form;

    /**
     * Handle an incoming authentication request.
     */
    public function login(): void
    {
        $this->validate();

        $this->form->authenticate();

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
    }
}; ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-500 to-indigo-700">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        <h2 class="text-2xl font-bold text-center text-gray-800">
            🎮 Rental PS BAMS
        </h2>

        <p class="text-center text-sm text-gray-600 mt-2">
            wih! udah punya akun nih keren nih 😎 <br>
            sekarang login yuk!
        </p>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 mt-4" :status="session('status')" />

        <form wire:submit="login" class="mt-6">

            <!-- Email -->
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input
                    wire:model="form.email"
                    id="email"
                    type="email"
                    class="block mt-1 w-full rounded-lg"
                    required
                    autofocus
                />
                <x-input-error :messages="$errors->get('form.email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" value="Password" />
                <x-text-input
                    wire:model="form.password"
                    id="password"
                    type="password"
                    class="block mt-1 w-full rounded-lg"
                    required
                />
                <x-input-error :messages="$errors->get('form.password')" class="mt-2" />
            </div>

            <!-- Remember -->
            <div class="flex items-center mt-4">
                <input
                    wire:model="form.remember"
                    id="remember"
                    type="checkbox"
                    class="rounded border-gray-300 text-indigo-600"
                >
                <label for="remember" class="ml-2 text-sm text-gray-600">
                    Remember me
                </label>
            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full mt-6 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg transition"
            >
                🚀 Login Sekarang
            </button>

            <!-- Links -->
            <div class="text-center mt-4 text-sm text-gray-600">
                @if (Route::has('password.request'))
                    <a
                        href="{{ route('password.request') }}"
                        class="hover:underline text-indigo-600"
                        wire:navigate
                    >
                        Lupa password?
                    </a>
                @endif
            </div>

            <p class="text-center text-sm text-gray-600 mt-4">
                Belum punya akun?
                <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline">
                    Register
                </a>
            </p>

        </form>
    </div>
</div>
