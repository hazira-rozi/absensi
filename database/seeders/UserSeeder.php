<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin account
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@example.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Guru
        User::create([
            'name'         => 'Guru SMKN 1 Singkarak',
            'role'         => 'guru',
            'register_key' => strtoupper(bin2hex(random_bytes(4))),
        ]);

        // Tendik
        User::create([
            'name'         => 'Tendik SMKN 1 Singkarak',
            'role'         => 'tendik',
            'register_key' => strtoupper(bin2hex(random_bytes(4))),
        ]);

        // Siswa
        User::create([
            'name'         => 'Siswa SMKN 1 Singkarak',
            'role'         => 'siswa',
            'register_key' => strtoupper(bin2hex(random_bytes(4))),
        ]);
    }
}
