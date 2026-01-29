<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;

new #[Layout('layouts.guest')] class extends Component
{
    /**
     * Send an email verification notification to the user.
     */
    public function sendVerification(): void
    {
        if (Auth::user()->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

            return;
        }

        Auth::user()->sendEmailVerificationNotification();

        Session::flash('status', 'verification-link-sent');
    }

    /**
     * Log the current user out of the application.
     */
    public function logout(Logout $logout): void
    {
        $logout();

        $this->redirect('/', navigate: true);
    }
}; ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-600 via-indigo-600 to-blue-600 px-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8 text-center">

        <!-- Icon -->
        <div class="text-4xl mb-3">📩</div>

        <!-- Title -->
        <h2 class="text-2xl font-bold text-gray-800">
            Verifikasi Email Dulu Ya!
        </h2>

        <!-- Description -->
        <p class="text-sm text-gray-600 mt-3">
            Makasih sudah daftar di <b>Rental PS BAMS</b> 🎮 <br>
            Sebelum lanjut, cek email kamu dan klik link verifikasi yang kami kirim ya 😉
        </p>

        <!-- Status -->
        @if (session('status') == 'verification-link-sent')
            <div class="mt-4 text-sm font-medium text-green-600">
                ✅ Link verifikasi baru sudah dikirim ke email kamu!
            </div>
        @endif

        <!-- Actions -->
        <div class="mt-6 space-y-4">
            <button
                wire:click="sendVerification"
                class="w-full py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition"
            >
                🔄 Kirim Ulang Email Verifikasi
            </button>

            <button
                wire:click="logout"
                class="text-sm text-gray-500 hover:text-red-500 underline transition"
            >
                🚪 Logout
            </button>
        </div>

        <!-- Footer -->
        <p class="text-xs text-gray-400 mt-6">
            Tidak menemukan email? cek folder <b>Spam</b> juga ya 👀
        </p>

    </div>
</div>
