<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /** Akun contoh. Aman dijalankan ulang karena memakai firstOrCreate. */
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@minisoccer.test'], [
            'name' => 'Administrator',
            'password' => 'password',
            'level' => 'admin',
        ]);

        User::firstOrCreate(['email' => 'pelanggan@minisoccer.test'], [
            'name' => 'Pelanggan Contoh',
            'password' => 'password',
            'level' => 'pelanggan',
        ]);
    }
}
