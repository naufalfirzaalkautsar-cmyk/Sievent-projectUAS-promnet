<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        // hari_mulai / hari_tutup = selisih hari dari hari seeding (minus = sudah lewat)
        // 4 event pertama punya peran khusus untuk demo, JANGAN diubah urutannya:
        //   [0] normal   [1] kuota kecil (penuh)   [2] pendaftaran ditutup   [3] sudah selesai
        $daftarEvent = [
            [   // [0] event normal
                'kategori'   => 'Seminar',
                'judul'      => 'Dynamic',
                'deskripsi'  => 'Dynamic adalah seminar kepengawasan',
                'lokasi'     => 'Auditorium Kampus',
                'jam'        => '09:00',
                'hari_mulai' => 20,
                'hari_tutup' => 15,
                'kuota'      => 100,
                'poster'     => 'event/dynamic.jpeg',
            ],
            [   // [1] kuota kecil supaya bisa didemokan sebagai "kuota penuh"
                'kategori'   => 'Seminar',
                'judul'      => 'E-Time',
                'deskripsi'  => 'E-Time adalah seminar tentang isu politik dan pemerintahan',
                'lokasi'     => 'Aula Barat UPI Purwakarta',
                'jam'        => '13:00',
                'hari_mulai' => 10,
                'hari_tutup' => 7,
                'kuota'      => 2,
                'poster'     => 'event/e-time.jpeg',
            ],
            [   // [2] pendaftaran sudah ditutup, tapi event masih akan datang
                'kategori'   => 'Lomba',
                'judul'      => 'Integral 2',
                'deskripsi'  => 'Integral 2 adalah lomba seru seruan se hima psti',
                'lokasi'     => 'Tama theater terbuka',
                'jam'        => '08:00',
                'hari_mulai' => 3,
                'hari_tutup' => -1,
                'kuota'      => 30,
                'poster'     => 'event/integral2.jpeg',
            ],
            [   // [3] event yang sudah selesai
                'kategori'   => 'Aspirasi',
                'judul'      => 'Integral X Romawi',
                'deskripsi'  => 'Integral X Romawi adalah event penampungan aspirasi mahasiswa',
                'lokasi'     => 'Ruang Kelas PSTI 8',
                'jam'        => '10:00',
                'hari_mulai' => -10,
                'hari_tutup' => -14,
                'kuota'      => 50,
                'poster'     => 'event/integral-romawi.jpeg',
            ],

            // ===== event lainnya: salin blok di bawah untuk menambah event =====
            [
                'kategori'   => 'Lomba',
                'judul'      => 'Mikasi Estifest',
                'deskripsi'  => 'Lomba untuk menaungi minat dan bakat siswa/mahasiswa terbuka untuk umum',
                'lokasi'     => 'Aula Barat UPI Purwakarta',
                'jam'        => '15:00',
                'hari_mulai' => 25,
                'hari_tutup' => 20,
                'kuota'      => 60,
                'poster'     => 'event/mikasi-estifest.jpeg',
            ],
            [
                'kategori'   => 'Lomba',
                'judul'      => 'Pembubaran X Integral',
                'deskripsi'  => 'Kegiatan pembubaran hima PSTI berkolaborasi dengan Integral',
                'lokasi'     => 'Kolam renang Cisabuk',
                'jam'        => '19:00',
                'hari_mulai' => 30,
                'hari_tutup' => 26,
                'kuota'      => 150,
                'poster'     => 'event/pembubaran-integral.jpeg',
            ],

                        [
                'kategori'   => 'Pelatihan',
                'judul'      => 'Kelas Pelatihan KPK Kominfo',
                'deskripsi'  => 'KPK adalah kelas pelatihan untuk mempelajari bidang komunikasi dan informasi',
                'lokasi'     => 'Smart Classroom UPI Purwakarta',
                'jam'        => '09:00',
                'hari_mulai' => 5,
                'hari_tutup' => 3,
                'kuota'      => 40,
                'poster'     => 'event/kpk-kominfo.jpeg',
            ],
            [
                'kategori'   => 'Kunjungan',
                'judul'      => 'Kunjungan Industri',
                'deskripsi'  => 'Kunjungan industri kali ini mengunjungi axioo untuk mempelajari proses produksi laptop',
                'lokasi'     => 'PT Axioo Indonesia, jakarta',
                'jam'        => '07:00',
                'hari_mulai' => 12,
                'hari_tutup' => 8,
                'kuota'      => 80,
                'poster'     => 'event/kunjungan-industri.jpeg',
            ],
            [
                'kategori'   => 'Internal HIMA',
                'judul'      => 'Pembekalan HIMA PSTI 26',
                'deskripsi'  => 'Pembekalan HIMA PSTI 26 adalah kegiatan pembekalan untuk anggota baru HIMA PSTI',
                'lokasi'     => 'Villa Pamenang wanayasa',
                'jam'        => '08:00',
                'hari_mulai' => 15,
                'hari_tutup' => 12,
                'kuota'      => 70,
                'poster'     => 'event/pembekalan.jpeg',
            ],
            [
                'kategori'   => 'Open Recruitment',
                'judul'      => 'Rotasi 2026',
                'deskripsi'  => 'kegiatan ini adalah regenerasi dan orientasi mahasiswa baru PSTI',
                'lokasi'     => 'Villa Wanakula',
                'jam'        => '13:00',
                'hari_mulai' => 18,
                'hari_tutup' => 14,
                'kuota'      => 50,
                'poster'     => 'event/rotasi2026.jpeg',
            ],
            [
                'kategori'   => 'Pengabdian Masyarakat',
                'judul'      => 'Sospro',
                'deskripsi'  => 'Sosial project adalah bentuk kegiatan pengabdian masyarakat yang dilakukan oleh mahasiswa PSTI',
                'lokasi'     => 'Kampung di purwakarta',
                'jam'        => '10:00',
                'hari_mulai' => 22,
                'hari_tutup' => 18,
                'kuota'      => 40,
                'poster'     => 'event/sospro.jpeg',
            ],
            [
                'kategori'   => 'Kunjungan',
                'judul'      => 'Studi Banding',
                'deskripsi'  => 'Studi banding adalah kegiatan kunjungan ke kampus lain untuk mempelajari sistem kepengurusan di kampus tersebut',
                'lokasi'     => 'HMP TP UNJ',
                'jam'        => '08:00',
                'hari_mulai' => 28,
                'hari_tutup' => 23,
                'kuota'      => 45,
                'poster'     => 'event/studi-banding.jpeg',
            ],
        ];

        // ===== 1. Buat semua event =====
        $dibuat = [];

        foreach ($daftarEvent as $d) {
            // firstOrFail: error jelas kalau nama kategori tidak ada di KategoriSeeder
            $kategori = Kategori::where('nama_kategori', $d['kategori'])->firstOrFail();

            $dibuat[] = Event::create([
                'kategori_id'   => $kategori->id,
                'judul'         => $d['judul'],
                'deskripsi'     => $d['deskripsi'],
                'lokasi'        => $d['lokasi'],
                'tanggal_mulai' => now()->addDays($d['hari_mulai'])->setTimeFromTimeString($d['jam']),
                'batas_daftar'  => now()->addDays($d['hari_tutup'])->setTime(23, 59),
                'kuota'         => $d['kuota'],
                'poster'        => $d['poster'],
            ]);
        }

        // ===== 2. Mahasiswa demo (password semuanya: password) =====
        $budi = User::where('role', 'user')->orderBy('id')->first();

        [$citra, $dimas, $eka, $fajar, $gita] = collect([
            ['Citra Lestari',  '2507002'],
            ['Dimas Pratama',  '2507003'],
            ['Eka Nurhaliza',  '2507004'],
            ['Fajar Ramadhan', '2507005'],
            ['Gita Savitri',   '2507006'],
        ])->map(fn ($m) => User::create([
            'name'     => $m[0],
            'email'    => strtolower(explode(' ', $m[0])[0]) . '@sievent.test',
            'nim'      => $m[1],
            'password' => 'password',
            'role'     => 'user',
        ]))->all();

        // ===== 3. Pendaftaran demo =====
        $dibuat[0]->peserta()->attach([$budi->id, $citra->id, $dimas->id, $gita->id]);
        $dibuat[1]->peserta()->attach([$budi->id, $citra->id]);   // kuota 2 -> penuh
        $dibuat[2]->peserta()->attach([$dimas->id, $eka->id]);
        $dibuat[3]->peserta()->attach([$budi->id, $fajar->id]);
    }
}