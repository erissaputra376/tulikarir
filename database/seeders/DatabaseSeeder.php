<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Akun contoh untuk pengembangan (ganti kata sandinya sebelum dipakai sungguhan).
     */
    public function run(): void
    {
        User::updateOrCreate(['username' => 'aldi'], [
            'name' => 'Aldi',
            'email' => 'aldi@tunaker.test',
            'password' => 'aldi1234',
            'peran' => 'pelamar',
        ]);

        User::updateOrCreate(['username' => 'admin'], [
            'name' => 'Admin TuliKarir',
            'email' => 'admin@tunaker.test',
            'password' => 'admin123',
            'peran' => 'admin',
        ]);
    }
}
