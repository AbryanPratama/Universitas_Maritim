# Prompt Desain UI & Pengembangan — Universitas Maritim

## Formula 5 Komponen Prompt
1. **Platform & Jenis:** Desktop website landing page dan halaman modul khusus untuk Perguruan Tinggi (**Universitas Maritim**).
2. **Konteks & Pengguna:** Calon mahasiswa baru, taruna/mahasiswa aktif, dosen, dan mitra industri maritim.
3. **Tujuan Utama (Goal):** Memudahkan pengunjung mengakses profil kampus serta mencari dan melihat informasi **Pelatihan Bahari & Jadwal Kapal Latih**.
4. **Layout & Komponen:** Top utility bar, sticky navbar, hero section, sambutan & visi-misi, program studi, fasilitas, modul khusus Pelatihan Bahari & Jadwal Kapal Latih, berita & pengumuman, serta footer.
5. **Gaya Visual & Batasan:** Estetika maritim modern dan elegan, warna Deep Navy (`#0F172A`), Ocean Blue (`#0284C7`), Kuning Emas (`#F5B700`), latar putih bersih (`#FFFFFF`) / soft slate (`#F8FAFC`), font Plus Jakarta Sans & Inter, kontras WCAG AA, responsif 360px & 1366px.

---

## Prompt Layar 1 — Halaman Beranda (Google Stitch)

```text
Desain halaman beranda (landing page) website perguruan tinggi versi desktop yang modern dan elegan untuk "Universitas Maritim".

Target Pengguna: Calon mahasiswa baru, taruna/mahasiswa aktif, dosen, serta mitra industri maritim.
Tujuan Utama: Memudahkan pengunjung mengenal Universitas Maritim, menjelajahi program studi, dan mengakses jadwal pelatihan bahari serta kapal latih secara cepat dan intuitif.

Tata Letak & Komponen (dari atas ke bawah):
1. Top utility bar tipis berwarna navy gelap berisi tautan cepat: SIAKAD, E-Learning, Perpustakaan, dan pengubah bahasa (ID/EN).
2. Bilah navigasi utama (sticky navbar) dengan logo Universitas Maritim di kiri, tautan menu (Beranda, Profil, Program Studi, Fasilitas, Berita & Pengumuman, Pelatihan Bahari) di tengah, serta tombol CTA menonjol "Jadwal Kapal Latih" di kanan.
3. Hero Section lebar penuh dengan foto latar bertema kampus maritim/kapal latih berlapis gradasi gelap halus, judul utama tegas "Mencetak Pelaut & Insinyur Maritim Berdaya Saing Global", subjudul ringkas, dan dua tombol aksi ("Lihat Jadwal Kapal Latih" sebagai tombol utama, "Jelajahi Program Studi" sebagai tombol sekunder).
4. Bar statistik unggulan 4 kolom (Akreditasi Unggul, 4+ Program Studi Maritim, 96% Serapan Kerja, 3 Kapal Latih Aktif).
5. Bagian Sambutan Rektor dan ringkasan Visi & Misi kampus dalam layout dua kolom yang bersih.
6. Bagian "Program Studi Unggulan" dengan grid kartu rapi (Nautika, Teknika, Ketatalaksanaan Pelayaran Niaga, Teknologi Kelautan).
7. Bagian "Fasilitas Kampus" (Simulator Navigasi, Lab Permesinan Kapal, Dermaga Latih, Asrama Taruna).
8. Bagian highlight "Pelatihan Bahari & Jadwal Kapal Latih" yang menampilkan 3 kartu jadwal terdekat (nama pelatihan, kapal latih, tanggal, status badge Terjadwal/Berlangsung) dan tombol "Lihat Semua Jadwal".
9. Bagian "Berita & Pengumuman Kampus" dengan layout split (kartu berita utama di kiri, daftar 3 pengumuman akademik di kanan).
10. Footer terstruktur berwarna biru tua (dark navy) memuat alamat kampus, tautan cepat, kontak resmi, dan ikon media sosial.

Gaya Visual & Batasan Desain:
- Estetika: Bergengsi, bersih, lega, dan bernuansa kemaritiman modern.
- Palet Warna: Deep Navy (#0F172A) sebagai primer, Ocean Blue (#0284C7) sebagai sekunder, Kuning Emas (#F5B700) sebagai aksen, serta latar Putih Bersih (#FFFFFF) dan Abu-abu Lembut (#F8FAFC).
- Tipografi: Sans-serif (Plus Jakarta Sans untuk judul, Inter untuk teks isi) dengan hierarki visual jelas.
- Aksesibilitas: Kontras teks tinggi (standar WCAG AA; teks di atas tombol kuning #F5B700 berwarna #0F172A), ruang kosong lega, sudut membulat (12px), dan bayangan halus.
- Seluruh teks wajib dalam Bahasa Indonesia.
```

---

## Prompt Layar 2 — Halaman Pelatihan Bahari & Jadwal Kapal Latih (Google Stitch)

```text
Berdasarkan gaya visual dan komponen yang sama dengan halaman beranda "Universitas Maritim", buatkan halaman kedua berjudul "Pelatihan Bahari & Jadwal Kapal Latih".

Isi & Komponen Halaman:
1. Top utility bar dan sticky navbar yang konsisten dengan halaman beranda.
2. Header halaman ringkas dengan judul "Pelatihan Bahari & Jadwal Kapal Latih", breadcrumb (Beranda / Pelatihan Bahari), dan subjudul deskriptif.
3. Bar pencarian dan filter: kolom cari nama pelatihan/kapal latih, dropdown kategori (Semua, Pelatihan Keselamatan, Praktik Pelayaran, Sertifikasi), dan filter status (Semua, Terjadwal, Berlangsung, Selesai).
4. Daftar jadwal dalam grid kartu / tabel responsif yang menampilkan: nama pelatihan, kategori badge, nama kapal latih (contoh: KM Latih Nusantara 01), tanggal mulai–selesai, lokasi/rute, kuota peserta, instruktur, status badge berwarna, dan tombol "Detail".
5. Footer yang konsisten dengan halaman beranda.
```

---

## Daftar Revisi Desain (Google Stitch)

### Revisi 1 — Perubahan Warna Aksen ke Kuning Emas (`#F5B700`)
- **Tanggal:** 26 Desember 2026
- **Tujuan:** Menyelaraskan warna aksen tombol CTA, garis tipis di bawah navbar, dan ikon agar lebih cerah dan identik dengan tema kampus maritim, sambil menjaga kontras WCAG AA dengan teks Deep Navy (`#0F172A`).
- **Prompt Revisi:**

```text
Revisi 1 pada Design System dan seluruh halaman ("Beranda — Universitas Maritim" dan "Pelatihan Bahari & Jadwal Kapal Latih"):
1. Ubah seluruh warna aksen oranye/amber (#D97706) menjadi warna kuning emas cerah (#F5B700) yang elegan.
2. Terapkan warna kuning #F5B700 pada tombol CTA utama, garis aksen tipis di bawah navbar, dan ikon aksen/badge highlight.
3. Pastikan teks di dalam tombol kuning #F5B700 menggunakan warna Deep Navy (#0F172A) agar memenuhi standar kontras WCAG AA.
4. Pertahankan tata letak, struktur komponen, palet Deep Navy (#0F172A), Ocean Blue (#0284C7), latar putih (#FFFFFF), dan seluruh teks berbahasa Indonesia.
```

### Revisi 2 — Penyempurnaan Filter & Indikator Sisa Kuota (Layar 2)
- **Tanggal:** 26 Desember 2026
- **Tujuan:** Meningkatkan kemudahan penggunaan (*usability*) pada halaman **Pelatihan Bahari & Jadwal Kapal Latih** dengan menambahkan tombol reset filter serta indikator sisa kuota peserta yang cepat dipindai.
- **Prompt Revisi:**

```text
Revisi 2 pada halaman "Pelatihan Bahari & Jadwal Kapal Latih":
1. Tambahkan tombol "Reset Filter" yang jelas di samping bar pencarian dan dropdown filter (kategori & status) agar pengguna mudah mengembalikan semua daftar jadwal.
2. Pada setiap kartu jadwal, tambahkan indikator sisa kuota peserta yang mudah dipindai (misalnya progress bar tipis atau label tegas "Sisa 12 Kursi" / "Kuota Penuh").
3. Pastikan seluruh badge status (Terjadwal, Berlangsung, Selesai), tombol "Detail" berwarna kuning emas (#F5B700) dengan teks Deep Navy (#0F172A), dan jarak antar kartu tetap rapi serta konsisten dalam Bahasa Indonesia.
```

---

## Prompt Migrasi ke Laravel, Database & Panel Admin (OpenCode)

- **Tanggal:** 28 Desember 2026
- **Tujuan:** Memigrasikan halaman HTML statis hasil ekspor Stitch ke aplikasi dinamis berbasis Laravel, Blade, Tailwind CSS, dan MySQL lengkap dengan panel admin CRUD.
- **Prompt Implementasi:**

```text
Baca docs/PRD.md, AGENTS.md, DESIGN.md, serta file HTML statis index.html dan pelatihan-bahari.html yang sudah ada.
Migrasikan proyek ini ke Laravel + Blade + Tailwind CSS lengkap dengan database dan panel admin:

1. Database & Seeder:
   - Buat migration dan model MaritimeCourse (tabel maritime_courses) dengan kolom: id, kode_jadwal, judul, kategori, status (Terjadwal/Berlangsung/Selesai), nama_kapal_latih, tanggal_mulai, tanggal_selesai, lokasi, instruktur, kuota_maksimal, peserta_terdaftar, deskripsi, gambar (opsional), timestamps.
   - Buat DatabaseSeeder berisi minimal 6 data dummy jadwal kapal latih (sama seperti data yang tampil di halaman statis sebelumnya) dan 1 akun admin default (kredensial disetel secara lokal via seeder / tidak dipublikasikan di repositori).

2. Halaman Publik (Blade):
   - Pindahkan index.html ke resources/views/beranda.blade.php dan pelatihan-bahari.html ke resources/views/pelatihan-bahari.blade.php dengan layout yang rapi.
   - Ambil data jadwal kapal latih secara dinamis dari tabel maritime_courses (termasuk highlight 3 jadwal di Beranda, serta fitur search, filter kategori, filter status, Reset Filter, dan modal detail jadwal di halaman Pelatihan Bahari).

3. Panel Admin (/admin):
   - Buat sistem login & logout sederhana (autentikasi Laravel) untuk admin.
   - Buat dashboard admin (/admin) dengan ringkasan jumlah jadwal, total kuota, total peserta terdaftar, dan sisa kursi.
   - Buat CRUD lengkap (Create, Read, Update, Delete) untuk mengelola data maritime_courses, lengkap dengan validasi form, pesan sukses/error, dan tombol konfirmasi hapus.
   - Gunakan konsisten palet Deep Navy (#0F172A), Ocean Blue (#0284C7), dan Kuning Emas (#F5B700).
```
