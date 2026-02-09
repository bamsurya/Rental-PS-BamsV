<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Pelanggan;

class SetBamdinataAsAdmin extends Seeder
{
    public function run(): void
    {
        // 1. Cari user bamdinata
        $user = User::where('email', 'bamdinata@gmail.com')->first();

        if ($user) {
            // 2. Ubah role jadi admin
            $user->update(['role' => 'admin']);
            $this->command->info("✅ User '{$user->name}' role diubah jadi admin");

            // 3. Hapus data pelanggan (admin tidak perlu data pelanggan)
            $pelanggan = Pelanggan::where('user_id', $user->id)->first();
            if ($pelanggan) {
                $pelanggan->delete();
                $this->command->info("✅ Data pelanggan untuk '{$user->name}' dihapus");
            }

            $this->command->info("🎉 Selesai! {$user->name} sekarang adalah admin");
        } else {
            $this->command->error("❌ User dengan email bamdinata@gmail.com tidak ditemukan");
        }
    }
}