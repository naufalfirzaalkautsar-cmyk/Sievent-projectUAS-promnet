<?php

namespace Database\Factories;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    public function definition(): array
    {
        $mulai = fake()->dateTimeBetween('+10 days', '+3 months');

        return [
            'kategori_id'   => Kategori::inRandomOrder()->value('id'),
            'judul'         => fake()->randomElement(['Seminar', 'Workshop', 'Lomba', 'Pelatihan', 'Webinar'])
                               . ' ' .
                               fake()->randomElement(['Kecerdasan Buatan', 'Desain UI/UX', 'Kewirausahaan', 'Web Development', 'Data Science', 'Public Speaking']),
            'deskripsi'     => fake()->paragraph(3),
            'lokasi'        => fake()->randomElement(['Aula Utama', 'Lab Komputer 1', 'Gedung Serbaguna', 'Auditorium', 'Ruang Seminar B']),
            'tanggal_mulai' => $mulai,
            'batas_daftar'  => (clone $mulai)->modify('-3 days'),
            'kuota'         => fake()->numberBetween(20, 100),
            'poster'        => 'course/' . fake()->numberBetween(1, 6) . '.png',
        ];
    }
}