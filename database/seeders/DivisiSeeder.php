<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Divisi;

class DivisiSeeder extends Seeder
{
    public function run(): void
    {
        Divisi::create(['nama_divisi' => 'Manajemen']);
        Divisi::create(['nama_divisi' => 'Administrasi']);
        Divisi::create(['nama_divisi' => 'Teknisi Lapangan']);
        Divisi::create(['nama_divisi' => 'Gudang']);
        Divisi::create(['nama_divisi' => 'Helpdesk']);
    }
}
