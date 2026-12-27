<?php

namespace Database\Seeders;

use App\Models\MaritimeCourse;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@maritim.ac.id'],
            [
                'name' => 'Administrator Universitas Maritim',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        $jadwal = [
            [
                'kode_jadwal' => 'PLB-2026-12A',
                'judul' => 'Pelayaran Navigasi Pesisir & Radar',
                'kategori' => 'Praktik Pelayaran',
                'status' => 'Berlangsung',
                'tanggal_mulai' => '2026-12-20',
                'tanggal_selesai' => '2026-12-30',
                'lokasi' => 'Tanjung Priok – Selat Sunda',
                'kapal_latih' => 'KM Latih Samudra Jaya I',
                'instruktur' => 'Capt. Hendra Kusuma, M.Mar.',
                'kuota_maksimal' => 50,
                'peserta_terdaftar' => 48,
                'deskripsi' => 'Praktik olah gerak kapal, pengamatan radar ARPA, dan pelaporan posisi ECDIS di alur pelayaran padat Selat Sunda.',
                'gambar' => 'images/facility_pier.jpg',
            ],
            [
                'kode_jadwal' => 'PLB-2027-01B',
                'judul' => 'Diklat Basic Safety Training (BST)',
                'kategori' => 'Pelatihan Keselamatan',
                'status' => 'Terjadwal',
                'tanggal_mulai' => '2027-01-06',
                'tanggal_selesai' => '2027-01-14',
                'lokasi' => 'Dermaga Latih & Teluk Jakarta',
                'kapal_latih' => 'KM Latih Nusantara 01',
                'instruktur' => 'Capt. Rina Maharani, M.Mar.',
                'kuota_maksimal' => 60,
                'peserta_terdaftar' => 54,
                'deskripsi' => 'Pelatihan wajib keselamatan dasar pelaut mencakup teknik bertahan hidup di laut, pemadaman kebakaran kapal, dan P3K maritim.',
                'gambar' => 'images/hero_maritime_ship.jpg',
            ],
            [
                'kode_jadwal' => 'PLB-2027-01C',
                'judul' => 'Praktik Permesinan & Manajemen Muatan',
                'kategori' => 'Praktik Pelayaran',
                'status' => 'Terjadwal',
                'tanggal_mulai' => '2027-01-19',
                'tanggal_selesai' => '2027-01-28',
                'lokasi' => 'Jakarta – Semarang – Surabaya',
                'kapal_latih' => 'KM Latih Bahari Utama',
                'instruktur' => 'Ir. Agus Pratama, M.T., ATT-I',
                'kuota_maksimal' => 52,
                'peserta_terdaftar' => 42,
                'deskripsi' => 'Pelayaran lintas pantai utara Jawa untuk praktik pengoperasian mesin induk diesel, generator, dan stabilitas muatan.',
                'gambar' => 'images/facility_engine_lab.jpg',
            ],
            [
                'kode_jadwal' => 'PLB-2026-12D',
                'judul' => 'Sertifikasi Simulator Bridge & ECDIS',
                'kategori' => 'Sertifikasi',
                'status' => 'Berlangsung',
                'tanggal_mulai' => '2026-12-22',
                'tanggal_selesai' => '2026-12-29',
                'lokasi' => 'Lab Simulator & Dermaga Latih',
                'kapal_latih' => 'KM Latih Nusantara 01',
                'instruktur' => 'Capt. Darmawan Putra, M.Mar.',
                'kuota_maksimal' => 24,
                'peserta_terdaftar' => 24,
                'deskripsi' => 'Uji kompetensi penggunaan Electronic Chart Display and Information System (ECDIS) dan koordinasi tim anjungan.',
                'gambar' => 'images/facility_simulator.jpg',
            ],
            [
                'kode_jadwal' => 'PLB-2027-02E',
                'judul' => 'Pelatihan Advanced Fire Fighting (AFF)',
                'kategori' => 'Pelatihan Keselamatan',
                'status' => 'Terjadwal',
                'tanggal_mulai' => '2027-02-02',
                'tanggal_selesai' => '2027-02-07',
                'lokasi' => 'Dermaga Latih Universitas Maritim',
                'kapal_latih' => 'KM Latih Samudra Jaya I',
                'instruktur' => 'Capt. Surya Wibowo, M.Mar.',
                'kuota_maksimal' => 36,
                'peserta_terdaftar' => 28,
                'deskripsi' => 'Simulasi pengendalian kebakaran kompartemen mesin dan ruang muatan kapal serta koordinasi tim tanggap darurat.',
                'gambar' => 'images/news_cadets.jpg',
            ],
            [
                'kode_jadwal' => 'PLB-2026-12F',
                'judul' => 'Sertifikasi Operator Radio GMDSS',
                'kategori' => 'Sertifikasi',
                'status' => 'Selesai',
                'tanggal_mulai' => '2026-12-05',
                'tanggal_selesai' => '2026-12-15',
                'lokasi' => 'Teluk Jakarta – Kepulauan Seribu',
                'kapal_latih' => 'KM Latih Bahari Utama',
                'instruktur' => 'Drs. Bambang Sutrisno, M.Si.',
                'kuota_maksimal' => 40,
                'peserta_terdaftar' => 40,
                'deskripsi' => 'Pengoperasian sistem komunikasi marabahaya maritim global (GMDSS) melalui perangkat VHF, MF/HF, dan satelit Inmarsat.',
                'gambar' => 'images/facility_dormitory.jpg',
            ],
        ];

        foreach ($jadwal as $data) {
            MaritimeCourse::updateOrCreate(['kode_jadwal' => $data['kode_jadwal']], $data);
        }
    }
}
