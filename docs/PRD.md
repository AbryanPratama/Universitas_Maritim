# Product Requirements Document (PRD)
## Portal Resmi Universitas Maritim

- **Nama Mahasiswa:** Abryan Pratama
- **NIM:** C030325057
- **No. Project:** 13
- **Institusi:** Universitas Maritim
- **Modul Khusus:** Pelatihan Bahari & Jadwal Kapal Latih (`maritime_courses`)
- **Mata Kuliah:** Interaksi Manusia dan Komputer (IMK) / Web — Semester III
- **Dosen Pengampu:** Arifin Noor Asyikin
- **Tanggal Dokumen:** 26 Desember 2026
- **Versi:** 1.1

---

## 1. Latar Belakang & Tujuan Produk
Portal Resmi **Universitas Maritim** adalah aplikasi web berbasis *User-Centered Design (UCD)* yang menjadi pusat informasi akademik, profil institusi, serta layanan informasi **Pelatihan Bahari dan Jadwal Kapal Latih**.

**Tujuan utama:**
1. Memudahkan calon mahasiswa, taruna/mahasiswa aktif, dosen, dan mitra industri mengakses informasi kampus secara cepat, jelas, dan responsif.
2. Menyediakan halaman publik khusus untuk mengeksplorasi program pelatihan bahari dan jadwal pelayaran kapal latih (`maritime_courses`).
3. Menyediakan panel admin yang aman untuk mengelola (CRUD) seluruh data pelatihan bahari dan jadwal kapal latih.

---

## 2. Target Pengguna (User Persona) & Hak Akses

| Peran (Role) | Deskripsi Pengguna | Hak Akses |
| :--- | :--- | :--- |
| **Pengunjung / Publik** | Calon mahasiswa baru, taruna/mahasiswa aktif, mitra industri maritim, masyarakat umum | Melihat seluruh halaman publik, membaca berita/pengumuman, mencari & memfilter jadwal pelatihan bahari dan kapal latih (tanpa login). |
| **Administrator** | Pengelola portal kampus & bagian diklat maritim | Login ke dashboard admin; melakukan CRUD penuh (Tambah, Lihat, Ubah, Hapus) pada data `maritime_courses` (serta pengelolaan konten dasar portal bila diperlukan). |

---

## 3. Cakupan Fitur

### 3.1 Fitur Halaman Publik (Tanpa Login)
1. **Top Utility Bar & Sticky Navbar:** Tautan cepat (Beranda, Profil, Program Studi, Fasilitas, Berita & Pengumuman, Pelatihan Bahari & Kapal Latih) serta tombol aksi utama (CTA) yang mudah dijangkau.
2. **Hero Section:** Banner utama bertema kemaritiman dengan judul tegas, subjudul ringkas, dan dua tombol CTA (*Lihat Jadwal Kapal Latih* dan *Jelajahi Program Studi*).
3. **Sambutan Rektor / Pimpinan:** Pesan singkat pimpinan Universitas Maritim beserta foto.
4. **Visi & Misi:** Ringkasan visi, misi, dan tujuan strategis institusi.
5. **Program Studi:** Daftar program studi unggulan (misalnya Nautika, Teknika, Ketatalaksanaan Pelayaran Niaga, dan Teknologi Kelautan) dalam bentuk grid kartu yang rapi.
6. **Fasilitas Kampus:** Informasi fasilitas pendukung (simulator navigasi, laboratorium permesinan kapal, dermaga latih, asrama taruna).
7. **Berita & Pengumuman:** Berita utama kampus dan daftar pengumuman akademik terbaru.
8. **Modul Khusus — Pelatihan Bahari & Jadwal Kapal Latih (`maritime_courses`):**
   - Daftar pelatihan bahari & jadwal operasional kapal latih dalam tampilan kartu/tabel responsif.
   - Fitur pencarian berdasarkan nama pelatihan/kapal latih.
   - Filter berdasarkan status (Terjadwal, Berlangsung, Selesai) atau kategori pelatihan.
   - Halaman/modal detail pelatihan (tanggal berangkat & kembali, rute/lokasi, kapal latih, instruktur, kuota peserta, deskripsi).
9. **Footer:** Informasi alamat kampus, tautan cepat, kontak resmi, dan media sosial.

### 3.2 Fitur Panel Admin (Wajib Login)
1. **Autentikasi Admin:** Login dan logout admin untuk membatasi akses pengelolaan data.
2. **Dashboard Ringkas:** Menampilkan statistik jumlah pelatihan bahari aktif, jadwal kapal latih mendatang, dan pelatihan yang telah selesai.
3. **CRUD Modul Khusus (`maritime_courses`):**
   - **Create:** Menambah data pelatihan bahari dan jadwal kapal latih baru dengan validasi form.
   - **Read:** Menampilkan daftar seluruh data dalam tabel admin yang rapi.
   - **Update:** Memperbarui informasi jadwal, kuota, kapal latih, atau status pelatihan.
   - **Delete:** Menghapus data dengan konfirmasi agar terhindar dari penghapusan tidak sengaja.

---

## 4. Rancangan Struktur Data Utama (`maritime_courses`)

| Kolom | Tipe Data | Keterangan |
| :--- | :--- | :--- |
| `id` | BIGINT (PK, Auto Increment) | Identitas unik data |
| `title` | VARCHAR(255) | Nama pelatihan bahari / kegiatan kapal latih |
| `slug` | VARCHAR(255), Unique | URL ramah pembaca untuk halaman detail |
| `category` | VARCHAR(100) | Kategori (misal: *Pelatihan Keselamatan*, *Praktik Pelayaran*, *Sertifikasi*) |
| `vessel_name` | VARCHAR(150) | Nama kapal latih (misal: *KM Latih Nusantara 01*) |
| `instructor` | VARCHAR(150) | Nama instruktur / perwira pembimbing |
| `start_date` | DATE | Tanggal mulai pelatihan / keberangkatan |
| `end_date` | DATE | Tanggal selesai pelatihan / kembali |
| `location_route` | VARCHAR(255) | Lokasi dermaga atau rute pelayaran |
| `quota` | INTEGER | Batas maksimal peserta |
| `status` | ENUM(`terjadwal`, `berlangsung`, `selesai`) | Status pelaksanaan |
| `description` | TEXT | Penjelasan lengkap materi & persyaratan pelatihan |
| `created_at` | TIMESTAMP | Waktu pembuatan data |
| `updated_at` | TIMESTAMP | Waktu pembaruan terakhir |

---

## 5. Spesifikasi Teknis & Desain UI/UX
- **Stack Teknologi:** Laravel 13, Blade Template, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL di Supabase & Vercel (online).
- **Pendekatan Desain (IMK):** Estetika maritim modern dan bersih — warna primer Deep Navy Blue (`#0F172A`), warna sekunder Ocean Blue (`#0284C7`), warna aksen Kuning Emas (`#F5B700`), latar putih bersih (`#FFFFFF`) & soft slate (`#F8FAFC`).
- **Tipografi:** Sans-serif modern (`Plus Jakarta Sans` untuk judul, `Inter` untuk isi teks) dengan kontras tinggi (standar WCAG AA; teks di atas tombol `#F5B700` menggunakan `#0F172A`).
- **Responsivitas:** Tampilan rapi tanpa elemen terpotong atau *horizontal overflow* pada lebar **360 px (mobile)** dan **1366 px (desktop)**.
- **Keamanan:** File `.env`, API key Stitch, dan kredensial database tidak diunggah ke repositori GitHub publik.

---

## 6. Kriteria Selesai (Definition of Done)
Proyek dinyatakan selesai apabila:
1. Seluruh artefak wajib Tugas 1–8 tersedia lengkap di folder `docs/` dan `design/`.
2. Desain Google Stitch sudah direvisi minimal **2 kali** lengkap dengan tangkapan layar dan catatan revisinya.
3. Koneksi Stitch MCP ke Antigravity IDE berhasil diverifikasi dan desain berhasil diekspor ke folder `design/`.
4. Seluruh fitur dasar portal dan modul khusus **Pelatihan Bahari & Jadwal Kapal Latih** (`maritime_courses`) berjalan lancar tanpa error di sisi publik maupun CRUD admin.
5. Tampilan antarmuka rapi pada lebar layar **360 px** dan **1366 px**.
6. Seluruh tautan pengumpulan (link project online tanpa login, berkas web, laporan PDF `Laporan_UAS_IMK_Abryan Pratama_C030325057.pdf`, video YouTube 5–8 menit, dan link GitHub bersih tanpa `.env`/API key) siap dikumpulkan sebelum batas waktu **29 Desember 2026**.
