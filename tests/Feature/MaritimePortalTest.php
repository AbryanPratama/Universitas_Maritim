<?php

namespace Tests\Feature;

use App\Models\MaritimeCourse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaritimePortalTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_menampilkan_tiga_jadwal_dinamis(): void
    {
        MaritimeCourse::factory()->count(4)->create(['status' => 'Terjadwal']);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('Pelatihan Bahari &amp; Jadwal Kapal Latih', false)
            ->assertViewHas('highlightCourses', fn ($courses) => $courses->count() === 3);
    }

    public function test_halaman_pelatihan_menampilkan_seluruh_jadwal_dari_database(): void
    {
        $course = MaritimeCourse::factory()->create([
            'kode_jadwal' => 'PLB-2027-09X',
            'judul' => 'Praktik Navigasi Laut Lepas',
        ]);

        $response = $this->get('/pelatihan-bahari');

        $response->assertOk()
            ->assertSee('PLB-2027-09X')
            ->assertSee('Praktik Navigasi Laut Lepas');
    }

    public function test_panel_admin_membutuhkan_autentikasi(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/courses')->assertRedirect(route('admin.login'));
    }

    public function test_admin_dapat_masuk_dan_keluar(): void
    {
        User::create([
            'name' => 'Administrator Universitas Maritim',
            'email' => 'admin@maritim.ac.id',
            'password' => bcrypt('password123'),
        ]);

        $this->post('/admin/login', [
            'email' => 'admin@maritim.ac.id',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();

        $this->get('/admin')->assertOk()->assertSee('Dashboard Administrator');

        $this->post('/admin/logout')->assertRedirect(route('admin.login'));
        $this->assertGuest();
    }

    public function test_login_dengan_kredensial_salah_ditolak(): void
    {
        User::create([
            'name' => 'Administrator Universitas Maritim',
            'email' => 'admin@maritim.ac.id',
            'password' => bcrypt('password123'),
        ]);

        $this->from('/admin/login')
            ->post('/admin/login', [
                'email' => 'admin@maritim.ac.id',
                'password' => 'salah',
            ])
            ->assertRedirect('/admin/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_crud_jadwal_kapal_latih_lengkap(): void
    {
        $this->actingAs(User::create([
            'name' => 'Administrator Universitas Maritim',
            'email' => 'admin@maritim.ac.id',
            'password' => bcrypt('password123'),
        ]));

        $payload = [
            'kode_jadwal' => 'PLB-2027-10Z',
            'judul' => 'Diklat Keselamatan Dasar Angkatan X',
            'kategori' => 'Pelatihan Keselamatan',
            'status' => 'Terjadwal',
            'tanggal_mulai' => '2027-03-01',
            'tanggal_selesai' => '2027-03-10',
            'lokasi' => 'Dermaga Latih Universitas Maritim',
            'kapal_latih' => 'KM Latih Nusantara 01',
            'instruktur' => 'Capt. Andi Pratama, M.Mar.',
            'kuota_maksimal' => 40,
            'peserta_terdaftar' => 15,
            'deskripsi' => 'Pelatihan keselamatan dasar sesuai standar STCW.',
        ];

        $this->post('/admin/courses', $payload)
            ->assertRedirect('/admin/courses')
            ->assertSessionHas('success');

        $course = MaritimeCourse::where('kode_jadwal', 'PLB-2027-10Z')->firstOrFail();
        $this->assertSame(25, $course->sisa_kursi);

        $this->get('/admin/courses')->assertOk()->assertSee('Diklat Keselamatan Dasar Angkatan X');
        $this->get('/admin/courses/'.$course->id)->assertOk()->assertSee('Capt. Andi Pratama, M.Mar.');
        $this->get('/admin/courses/'.$course->id.'/edit')->assertOk();

        $this->put('/admin/courses/'.$course->id, array_merge($payload, [
            'status' => 'Berlangsung',
            'peserta_terdaftar' => 40,
        ]))->assertRedirect('/admin/courses');

        $course->refresh();
        $this->assertSame('Berlangsung', $course->status);
        $this->assertSame(0, $course->sisa_kursi);

        $this->delete('/admin/courses/'.$course->id)->assertRedirect('/admin/courses');
        $this->assertDatabaseMissing('maritime_courses', ['id' => $course->id]);
    }

    public function test_validasi_form_menolak_peserta_melebihi_kuota(): void
    {
        $this->actingAs(User::create([
            'name' => 'Administrator Universitas Maritim',
            'email' => 'admin@maritim.ac.id',
            'password' => bcrypt('password123'),
        ]));

        $this->post('/admin/courses', [
            'kode_jadwal' => 'PLB-2027-VAL',
            'judul' => 'Jadwal Uji Validasi',
            'kategori' => 'Sertifikasi',
            'status' => 'Terjadwal',
            'tanggal_mulai' => '2027-04-01',
            'tanggal_selesai' => '2027-04-05',
            'lokasi' => 'Dermaga Latih',
            'kapal_latih' => 'KM Latih Bahari Utama',
            'kuota_maksimal' => 20,
            'peserta_terdaftar' => 25,
            'deskripsi' => 'Deskripsi uji validasi.',
        ])->assertSessionHasErrors('peserta_terdaftar');
    }
}
