<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $table = 'event';

    protected $fillable = [
        'kategori_id', 'judul', 'deskripsi', 'lokasi',
        'tanggal_mulai', 'batas_daftar', 'kuota', 'poster',
    ];

    // agar kolom tanggal otomatis jadi objek Carbon (bisa di-format di Blade)
    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'datetime',
            'batas_daftar'  => 'datetime',
        ];
    }

    // Setiap event dimiliki oleh satu kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    // MANY-TO-MANY: satu event punya banyak peserta (user) lewat tabel pendaftaran
    public function peserta()
    {
        return $this->belongsToMany(User::class, 'pendaftaran', 'event_id', 'user_id')
                    ->withTimestamps();
    }

    // Sisa kuota = kuota total - jumlah pendaftar
    public function sisaKuota(): int
    {
        return $this->kuota - $this->peserta()->count();
    }

    // Mengembalikan URL poster, baik dari seeder maupun hasil upload
    public function posterUrl(): string
    {
        if (!$this->poster) {
            return asset('assetsUser/img/course/1.png');       // gambar cadangan
        }

        if (str_starts_with($this->poster, 'posters/')) {
            return asset('storage/' . $this->poster);          // hasil upload
        }

        return asset('assetsUser/img/' . $this->poster);       // data dari seeder
    }
}