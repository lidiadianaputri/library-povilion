<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin Perpustakaan',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'admin'
        ]);

        // Petugas
        User::create([
            'name' => 'Petugas Perpustakaan',
            'email' => 'petugas@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'petugas'
        ]);

        // User/Peminjam
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'peminjam',
            'telepon' => '081234567890'
        ]);

        User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'peminjam',
            'telepon' => '081234567891'
        ]);

        User::create([
            'name' => 'Ahmad Rizki',
            'email' => 'ahmad@gmail.com',
            'password' => Hash::make('123456'),
            'role' => 'peminjam',
            'telepon' => '081234567892'
        ]);
    }
}
