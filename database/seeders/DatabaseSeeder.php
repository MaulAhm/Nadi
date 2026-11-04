<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(CatalogSeeder::class);

        // Akun admin awal. Ganti kata sandi segera setelah login pertama.
        User::firstOrCreate(
            ['username' => 'admin'],
            ['password' => env('NADI_ADMIN_PASSWORD', 'ganti-saya-123'), 'role' => 'admin']
        );
    }
}
