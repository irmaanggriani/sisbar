<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // Pastikan model User diimpor
use Illuminate\Support\Facades\Hash; // Untuk hashing password

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Data pengguna dummy
        $users = [
            [
                'name' => 'Manajer',
                'email' => 'manajer@gmail.com',
                'password' => Hash::make('123456'), // Hashing password
                'role' => 'Manajer',
            ],
            [
                'name' => 'Direktur',
                'email' => 'direktur@gmail.com',
                'password' => Hash::make('123456'),
                'role' => 'Direktur',
            ],
            [
                'name' => 'Karyawan',
                'email' => 'karyawan@gmail.com',
                'password' => Hash::make('123456'),
                'role' => 'Karyawan',
            ],
        ];

        // Loop untuk membuat setiap pengguna
        foreach ($users as $user) { 
            User::create($user); // Menambahkan ke tabel users
        }
    }
}
