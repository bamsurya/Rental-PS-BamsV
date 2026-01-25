<?php

use Illuminate\Support\Facades\Password;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    public string $email = '';

    public function sendResetLink(): void
    {
        $this->validate([
            'email' => ['required', 'email'],
        ]);

        $status = Password::sendResetLink([
            'email' => $this->email,
        ]);

        if ($status === Password::RESET_LINK_SENT) {
            session()->flash('status', __($status));
        } else {
            $this->addError('email', __($status));
        }
    }
};
?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-500 to-indigo-700">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        <h2 class="text-2xl font-bold text-center text-gray-800">
            🔐 Lupa Password?
        </h2>

        <p class="text-center text-sm text-gray-600 mt-2 leading-relaxed">
            waduh 🫥! kamu lupa ya sama password mu? <br>
            ya udah deh bikin yang baru ya ✨ <br>
            tapi di ingat password baru ya 🤗
        </p>

        <!-- Status -->
        @if (session('status'))
            <div class="mt-4 text-sm text-green-600 bg-green-50 border border-green-200 rounded-lg p-3">
                {{ session('status') }}
            </div>
        @endif

        <form wire:submit="sendResetLink" class="mt-6">

            <!-- Email -->
            <div>
                <x-input-label for="email" value="Email" />
                <x-text-input
                    wire:model="email"
                    id="email"
                    type="email"
                    class="block mt-1 w-full rounded-lg"
                    placeholder="masukkan email kamu"
                    required
                    autofocus
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full mt-6 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 rounded-lg transition"
            >
                📩 Kirim Link Reset Password
            </button>

            <!-- Back -->
            <p class="text-center text-sm text-gray-600 mt-4">
                Ingat passwordnya?
                <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">
                    Login lagi
                </a>
            </p>

        </form>
    </div>
</div>
