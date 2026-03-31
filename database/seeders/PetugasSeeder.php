<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Petugas;
use Illuminate\Support\Facades\Hash;

class PetugasSeeder extends Seeder
 {public function run()
{
    Petugas::create([
        'nama' => 'Admin Utama',
        'username' => 'admin',
        'password' => Hash::make('admin123'),
        'role' => 'admin',
        'email' => 'admin@mail.com',
        'telepon' => '08123456789'
    ]);
}
 }

