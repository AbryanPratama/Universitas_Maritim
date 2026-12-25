# AGENTS.md — Panduan Agen Proyek Universitas Maritim

## 1. Identitas Proyek
- **Proyek:** Portal Resmi Universitas Maritim (UAS IMK — Project 13)
- **Pengembang:** Abryan Pratama (C030325057)
- **Modul Khusus Wajib:** Pelatihan Bahari & Jadwal Kapal Latih (`maritime_courses`)
- **Dokumen Rujukan Utama:** `docs/PRD.md`, `DESIGN.md`, `design/`

## 2. Aturan Stack & Teknis
- **Stack Target:** Laravel 13, Blade Template, Tailwind CSS, Alpine.js, MySQL (lokal), PostgreSQL di Supabase & Vercel (online).
- **Responsivitas Wajib:** Rapi tanpa *horizontal overflow* pada lebar **360 px (mobile)** dan **1366 px (desktop)**.
- **Bahasa Antarmuka:** Seluruh teks antarmuka pengguna wajib menggunakan **Bahasa Indonesia** yang jelas dan profesional.

## 3. Pedoman Desain (IMK / UCD)
- **Tema:** Maritim modern, bersih, dan kredibel.
- **Palet Warna:**
  - Primer: Deep Navy Blue (`#0F172A`)
  - Sekunder: Ocean Blue (`#0284C7`)
  - Aksen: Kuning Emas (`#F5B700`)
  - Latar: Putih Bersih (`#FFFFFF`) & Soft Slate (`#F8FAFC`)
- **Tipografi:** `Plus Jakarta Sans` (judul) dan `Inter` (isi teks).
- **Aksesibilitas:** Kontras teks memenuhi standar WCAG AA (teks di atas tombol kuning `#F5B700` wajib `#0F172A`), area klik tombol nyaman di layar sentuh, dan navigasi jelas.

## 4. Konvensi Kerja Agen
1. Selalu baca `docs/PRD.md` dan `DESIGN.md` sebelum menulis atau mengubah kode antarmuka.
2. Jangan pernah menulis, menampilkan, atau melakukan commit file `.env`, API key Stitch, maupun password ke repositori GitHub.
3. Pisahkan komponen tampilan yang berulang (navbar, header, footer) agar rapi dan mudah dipelihara.
4. Pastikan setiap halaman memiliki navigasi yang berfungsi baik antara halaman beranda dan modul **Pelatihan Bahari & Jadwal Kapal Latih**.
5. Jelaskan ringkasan perubahan file setiap kali selesai mengerjakan tugas.
