<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $daftar = [
            'Seminar',
            'Workshop',
            'Lomba',
            'Aspirasi',
            'Pelatihan',
            'Kunjungan',
            'Open Recruitment',
            'Pengabdian Masyarakat',
            'Internal HIMA',
        ];

        foreach ($daftar as $nama) {
            Kategori::create(['nama_kategori' => $nama]);
        }
    }
}