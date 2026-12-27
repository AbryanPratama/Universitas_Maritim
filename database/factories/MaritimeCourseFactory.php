<?php

namespace Database\Factories;

use App\Models\MaritimeCourse;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<MaritimeCourse> */
class MaritimeCourseFactory extends Factory
{
    protected $model = MaritimeCourse::class;

    public function definition(): array
    {
        $mulai = fake()->dateTimeBetween('now', '+3 months');
        $selesai = (clone $mulai)->modify('+5 days');

        return [
            'kode_jadwal' => 'PLB-'.fake()->unique()->numerify('2027-##A'),
            'judul' => fake()->sentence(4),
            'kategori' => fake()->randomElement(MaritimeCourse::KATEGORI),
            'status' => fake()->randomElement(MaritimeCourse::STATUS),
            'tanggal_mulai' => $mulai->format('Y-m-d'),
            'tanggal_selesai' => $selesai->format('Y-m-d'),
            'lokasi' => 'Dermaga Latih Universitas Maritim',
            'kapal_latih' => 'KM Latih Nusantara 01',
            'instruktur' => 'Capt. Hendra Kusuma, M.Mar.',
            'kuota_maksimal' => 40,
            'peserta_terdaftar' => 24,
            'deskripsi' => fake()->paragraph(),
            'gambar' => 'images/hero_maritime_ship.jpg',
        ];
    }
}
