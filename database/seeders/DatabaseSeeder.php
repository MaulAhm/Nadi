<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CatalogSeeder::class);

        // Akun admin awal, dibuat sekali. Ganti kata sandi segera setelah login pertama.
        if (User::where('username', 'admin')->exists()) {
            return;
        }

        $password = config('nadi.admin_password');

        if (! $password) {
            // Repo ini bisa publik, jadi kata sandi bawaan tidak boleh dipakai di server sungguhan.
            if (app()->isProduction()) {
                throw new RuntimeException('NADI_ADMIN_PASSWORD wajib diisi di production sebelum deploy pertama.');
            }

            $password = 'ganti-saya-123';
        }

        User::create(['username' => 'admin', 'password' => $password, 'role' => 'admin']);
    }
}
