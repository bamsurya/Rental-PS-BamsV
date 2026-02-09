<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pelanggan;

class CreatePelangganForExistingUsers extends Seeder
{
    public function run(): void
    {
        // Ambil semua user dengan role 'user' yang belum punya pelanggan
        $users = User::where('role', 'user')
            ->doesntHave('pelanggan')
            ->get();

        $this->command->info("Ditemukan {$users->count()} user yang belum punya pelanggan.");

        foreach ($users as $user) {
            // Buat pelanggan baru untuk user ini
            $pelanggan = Pelanggan::create([
                'user_id' => $user->id,
                'nama' => $user->name,
                'no_hp' => '081234567890', // Default, bisa diubah nanti
                'alamat' => 'Alamat belum diisi',
                'no_ktp' => str_pad($user->id, 16, '0', STR_PAD_LEFT), // Generate KTP unik dari user ID
            ]);

            $this->command->info("✅ Pelanggan dibuat untuk user: {$user->name} (Email: {$user->email})");
        }

        $this->command->info("🎉 Selesai! Total pelanggan dibuat: {$users->count()}");
    }
}