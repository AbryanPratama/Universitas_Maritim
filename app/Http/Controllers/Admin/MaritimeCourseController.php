<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MaritimeCourse;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MaritimeCourseController extends Controller
{
    /**
     * Daftar seluruh jadwal kapal latih di panel admin.
     */
    public function index(Request $request): View
    {
        $courses = MaritimeCourse::query()
            ->search($request->input('q'))
            ->kategori($request->input('kategori'))
            ->status($request->input('status'))
            ->orderBy('tanggal_mulai')
            ->paginate(10)
            ->withQueryString();

        return view('admin.courses.index', compact('courses'));
    }

    /**
     * Form tambah jadwal baru.
     */
    public function create(): View
    {
        return view('admin.courses.create', [
            'course' => new MaritimeCourse([
                'status' => 'Terjadwal',
                'kategori' => MaritimeCourse::KATEGORI[0],
                'kuota_maksimal' => 40,
                'peserta_terdaftar' => 0,
            ]),
        ]);
    }

    /**
     * Simpan jadwal baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);

        $data['gambar'] = $this->simpanGambar($request, null);

        MaritimeCourse::create($data);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Jadwal kapal latih berhasil ditambahkan.');
    }

    /**
     * Detail lengkap satu jadwal kapal latih.
     */
    public function show(MaritimeCourse $course): View
    {
        return view('admin.courses.show', compact('course'));
    }

    /**
     * Form ubah jadwal.
     */
    public function edit(MaritimeCourse $course): View
    {
        return view('admin.courses.edit', compact('course'));
    }

    /**
     * Simpan perubahan jadwal.
     */
    public function update(Request $request, MaritimeCourse $course): RedirectResponse
    {
        $data = $this->validateData($request, $course);

        $data['gambar'] = $this->simpanGambar($request, $course);

        $course->update($data);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Jadwal kapal latih berhasil diperbarui.');
    }

    /**
     * Hapus jadwal kapal latih.
     */
    public function destroy(MaritimeCourse $course): RedirectResponse
    {
        $this->hapusFileGambar($course->gambar);
        $course->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Jadwal kapal latih berhasil dihapus.');
    }

    /**
     * Validasi form jadwal kapal latih.
     *
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?MaritimeCourse $course = null): array
    {
        $uniqueKode = Rule::unique('maritime_courses', 'kode_jadwal');
        if ($course) {
            $uniqueKode->ignore($course->id);
        }

        return $request->validate([
            'kode_jadwal' => ['required', 'string', 'max:50', $uniqueKode],
            'judul' => ['required', 'string', 'max:255'],
            'kategori' => ['required', Rule::in(MaritimeCourse::KATEGORI)],
            'status' => ['required', Rule::in(MaritimeCourse::STATUS)],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'lokasi' => ['required', 'string', 'max:255'],
            'kapal_latih' => ['required', 'string', 'max:150'],
            'instruktur' => ['nullable', 'string', 'max:150'],
            'kuota_maksimal' => ['required', 'integer', 'min:1', 'max:1000'],
            'peserta_terdaftar' => ['required', 'integer', 'min:0', 'lte:kuota_maksimal'],
            'deskripsi' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_gambar' => ['nullable', 'boolean'],
        ], [
            'kode_jadwal.required' => 'Kode jadwal wajib diisi.',
            'kode_jadwal.unique' => 'Kode jadwal sudah digunakan oleh jadwal lain.',
            'judul.required' => 'Judul pelatihan wajib diisi.',
            'kategori.required' => 'Kategori pelatihan wajib dipilih.',
            'kategori.in' => 'Kategori pelatihan tidak valid.',
            'status.required' => 'Status pelaksanaan wajib dipilih.',
            'status.in' => 'Status pelaksanaan tidak valid.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'lokasi.required' => 'Lokasi atau rute wajib diisi.',
            'kapal_latih.required' => 'Nama kapal latih wajib diisi.',
            'kuota_maksimal.required' => 'Kuota maksimal wajib diisi.',
            'kuota_maksimal.min' => 'Kuota maksimal minimal 1 peserta.',
            'peserta_terdaftar.required' => 'Jumlah peserta terdaftar wajib diisi.',
            'peserta_terdaftar.min' => 'Jumlah peserta tidak boleh negatif.',
            'peserta_terdaftar.lte' => 'Peserta terdaftar tidak boleh melebihi kuota maksimal.',
            'deskripsi.required' => 'Deskripsi pelatihan wajib diisi.',
            'gambar.image' => 'File gambar harus berupa berkas gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }

    /**
     * Simpan gambar yang diunggah ke public/images/courses.
     */
    private function simpanGambar(Request $request, ?MaritimeCourse $course): ?string
    {
        if ($request->boolean('hapus_gambar')) {
            $this->hapusFileGambar($course?->gambar);

            return null;
        }

        if (! $request->hasFile('gambar')) {
            return $course?->gambar;
        }

        $this->hapusFileGambar($course?->gambar);

        $file = $request->file('gambar');
        $namaFile = 'kursus-'.time().'-'.Str::random(8).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('images/courses'), $namaFile);

        return 'images/courses/'.$namaFile;
    }

    /**
     * Hapus berkas gambar hasil unggahan admin (tidak menghapus aset bawaan).
     */
    private function hapusFileGambar(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'images/courses/')) {
            return;
        }

        $lengkap = public_path($path);
        if (File::exists($lengkap)) {
            File::delete($lengkap);
        }
    }
}
