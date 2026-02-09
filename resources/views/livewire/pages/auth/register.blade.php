<?php

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Livewire\Attributes\Layout;
use Livewire\Volt\Component;
use App\Models\Pelanggan;


new #[Layout('layouts.guest')] class extends Component
{
    public string $name = '';
    public string $no_hp = '';
    public string $alamat = '';
    public string $no_ktp = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    
    /**
     * Handle an incoming registration request.
     */
    public function register()
    {
        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed'],
            'no_hp' => ['required'],
            'alamat' => ['required'],
            'no_ktp' => ['required', 'unique:pelanggans,no_ktp'],
        ]);

        // 1️⃣ Buat user - SEMUA OTOMATIS JADI 'user'
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user', // ✅ Semua yang daftar langsung jadi user
        ]);

        // 2️⃣ Buat pelanggan otomatis
        Pelanggan::create([
            'user_id' => $user->id,
            'nama' => $validated['name'],
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'],
            'no_ktp' => $validated['no_ktp'],
        ]);

        // 3️⃣ Login & redirect
        event(new Registered($user));
        Auth::login($user);
        
        return redirect()->route('dashboard');
    }
}; ?>

<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-pink-500 to-purple-700">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl p-8">

        <h2 class="text-2xl font-bold text-center text-gray-800">
            🎮 Rental PS BAMS
        </h2>

        <p class="text-center text-sm text-gray-600 mt-2">
            belum punya akun? <br>
            yuk buat sekarang dan jadilah customer kami ❤️
        </p>

        <form wire:submit="register" class="mt-6">

            <!-- Name -->
            <div>
                <x-input-label for="name" value="Nama Lengkap" />
                <x-text-input
                    wire:model="name"
                    id="name"
                    type="text"
                    class="block mt-1 w-full rounded-lg"
                    required
                    autofocus
                />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Email -->
            <div class="mt-4">
                <x-input-label for="email" value="Email" />
                <x-text-input
                    wire:model="email"
                    id="email"
                    type="email"
                    class="block mt-1 w-full rounded-lg"
                    required
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div class="mt-4">
                <x-input-label for="password" value="Password" />
                <x-text-input
                    wire:model="password"
                    id="password"
                    type="password"
                    class="block mt-1 w-full rounded-lg"
                    required
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- No HP -->
            <div class="mt-4">
                <x-input-label value="No HP" />
                <x-text-input wire:model="no_hp" type="text" class="block mt-1 w-full rounded-lg" />
                <x-input-error :messages="$errors->get('no_hp')" />
            </div>

            <!-- Alamat -->
            <div class="mt-4">
                <x-input-label value="Alamat" />
                <textarea wire:model="alamat"
                    class="block mt-1 w-full rounded-lg border-gray-300"></textarea>
                <x-input-error :messages="$errors->get('alamat')" />
            </div>

            <!-- No KTP -->
            <div class="mt-4">
                <x-input-label value="No KTP" />
                <x-text-input wire:model="no_ktp" type="text" class="block mt-1 w-full rounded-lg" />
                <x-input-error :messages="$errors->get('no_ktp')" />
            </div>

            <!-- Confirm Password -->
            <div class="mt-4">
                <x-input-label for="password_confirmation" value="Ulangi Password" />
                <x-text-input
                    wire:model="password_confirmation"
                    id="password_confirmation"
                    type="password"
                    class="block mt-1 w-full rounded-lg"
                    required
                />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>

            <!-- Button -->
            <button
                type="submit"
                class="w-full mt-6 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-2 rounded-lg transition"
            >
                ✨ Daftar Sekarang
            </button>

            <!-- Login Link -->
            <p class="text-center text-sm text-gray-600 mt-4">
                Sudah punya akun?
                <a href="{{ route('login') }}" class="text-purple-600 font-semibold hover:underline" wire:navigate>
                    Login di sini
                </a>
            </p>

        </form>
    </div>
</div>