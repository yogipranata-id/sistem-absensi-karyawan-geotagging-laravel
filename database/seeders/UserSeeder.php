<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin Demo',
                'email' => 'admin@example.com',
                'role' => 'admin',
                'id_divisi' => 1,
                'alamat' => config('company.address'),
                'no_telp' => '0812-3456-7890',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi@example.com',
                'role' => 'karyawan',
                'id_divisi' => 3,
                'alamat' => 'Jl. Demo Karyawan No. 1, Pekanbaru',
                'no_telp' => '0812-0000-0001',
            ],
            [
                'name' => 'Siti Rahma',
                'email' => 'siti@example.com',
                'role' => 'karyawan',
                'id_divisi' => 4,
                'alamat' => 'Jl. Demo Karyawan No. 2, Pekanbaru',
                'no_telp' => '0812-0000-0002',
            ],
            [
                'name' => 'Andi Wijaya',
                'email' => 'andi@example.com',
                'role' => 'karyawan',
                'id_divisi' => 5,
                'alamat' => 'Jl. Demo Karyawan No. 3, Pekanbaru',
                'no_telp' => '0812-0000-0003',
            ],
            [
                'name' => 'Rina Putri',
                'email' => 'rina@example.com',
                'role' => 'karyawan',
                'id_divisi' => 2,
                'alamat' => 'Jl. Demo Karyawan No. 4, Pekanbaru',
                'no_telp' => '0812-0000-0004',
            ],
        ];

        foreach ($users as $user) {
            User::create($user + [
                'password' => Hash::make('password'),
            ]);
        }
    }
}
