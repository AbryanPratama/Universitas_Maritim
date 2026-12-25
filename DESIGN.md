---
name: "Universitas Maritim"
description: "Sistem desain institusi pendidikan tinggi kemaritiman modern yang berwibawa, bersih, lega, dan berstandar aksesibilitas tinggi."
source: "Google Stitch MCP — projects/9251875442398632461"
designSystemId: "assets/canvas_node_node_10009100253966534030"
updatedAt: "2026-12-26"
---

# DESIGN.md — Sistem Desain Universitas Maritim

## 1. Gambaran Umum (Overview)

Sistem desain **Universitas Maritim** dirancang untuk menghadirkan kesan institusi pendidikan tinggi kemaritiman yang bergengsi, terpercaya, dan modern bagi calon mahasiswa baru, taruna aktif, dosen, serta mitra industri pelayaran. Pendekatan visualnya memadukan estetika **Corporate / Modern** dengan ruang kosong yang lega (*generous whitespace*), struktur grid yang disiplin, serta aksen maritim yang berwibawa tanpa terasa kaku.

Dominasi **Deep Navy** (`#0F172A`) memberikan fondasi otoritas akademik dan ketegasan bahari, **Ocean Blue** (`#0284C7`) menghadirkan dinamika teknologi kelautan modern, dan **Kuning Emas / Warm Gold** (`#F5B700`) menandai pencapaian unggulan, garis aksen navigasi, serta ajakan bertindak (*call-to-action*) utama. Seluruh antarmuka wajib menggunakan **Bahasa Indonesia** yang lugas, formal-hangat, dan berorientasi tindakan.

**Layar acuan (ekspor Google Stitch):**
- **Beranda — Universitas Maritim** (`1280 × 4669 px`, Desktop) → `design/screens/beranda.html`
- **Pelatihan Bahari & Jadwal Kapal Latih** (`1280 × 1735 px`, Desktop) → `design/screens/pelatihan-bahari.html`

---

## 2. Palet Warna (Colors)

Palet warna berakar pada identitas maritim klasik yang diperbarui untuk kejelasan layar modern. Setiap pasangan teks dan latar wajib memenuhi standar kontras **WCAG AA (≥ 4.5:1)**.

### Warna Utama & Merek
| Token | Hex | Peran Utama |
| :--- | :--- | :--- |
| `deep-navy` / `light-primary` | `#0F172A` | Primer — top utility bar, footer, tipografi judul, teks tombol kuning emas, kontainer ikon logo |
| `ocean-blue` | `#0284C7` | Sekunder (merek) — fokus input/ring, aksen kelautan, identitas visual |
| `warm-gold` | `#F5B700` | Aksen — tombol CTA utama, garis aksen bawah navbar (`border-b-2`), ikon highlight, indikator kuota mendekati penuh |
| `pure-white` / `light-surface` | `#FFFFFF` | Latar utama halaman, permukaan kartu, teks di atas navy/gelap |
| `soft-gray` / `light-surface-container` | `#F8FAFC` | Latar alternatif antar-section, permukaan kontainer bertingkat |

### Warna Semantik & Netral Pendukung
| Token | Hex | Peran |
| :--- | :--- | :--- |
| `navy-muted` | `#283044` | Hover tombol navy, kontainer ikon di footer gelap |
| `ocean-tint` / `light-secondary-container` | `#E7F2FF` | Latar badge status *Terjadwal*, highlight lembut |
| `gold-tint` | `#FEF3C7` | Latar badge *Sisa X Kursi* (kuota terbatas) & sorotan aksen |
| `success` | `#047857` | Teks/ikon status *Berlangsung* |
| `on-success` | `#FFFFFF` | Teks di atas latar `success` solid |
| `success-tint` | `#ECFDF5` | Latar badge status *Berlangsung* |
| `warning` | `#B45309` | Peringatan tingkat menengah |
| `on-warning` | `#FFFFFF` | Teks di atas latar `warning` solid |
| `error` | `#BA1A1A` | Status kesalahan / kuota penuh |
| `on-error` | `#FFFFFF` | Teks di atas latar `error` solid |
| `light-on-primary` | `#FFFFFF` | Teks di atas `deep-navy` |
| `light-primary-container` | `#DAE2FD` | Kontainer primer lembut |
| `light-on-primary-container` | `#131B2E` | Teks di atas `light-primary-container` |
| `light-secondary` | `#006398` | Varian sekunder berkontras tinggi untuk tautan, ikon, dan garis tab aktif |
| `light-on-secondary` | `#FFFFFF` | Teks di atas `light-secondary` |
| `light-on-secondary-container` | `#001D31` | Teks badge *Terjadwal* |
| `light-tertiary` | `#904D00` | Teks kontras tinggi di atas `gold-tint` / `light-tertiary-container` |
| `light-on-tertiary` | `#FFFFFF` | Teks di atas `light-tertiary` solid |
| `light-tertiary-container` | `#FFEDE3` | Latar badge *Akreditasi Unggul* / warning lembut |
| `light-on-tertiary-container` | `#2F1500` | Teks di atas `light-tertiary-container` |
| `light-surface-container-high` | `#F1F5F9` | Latar badge kategori, track progress bar kuota, hover tombol netral |
| `light-on-surface` | `#0F172A` | Teks utama di atas putih/soft-gray |
| `light-on-surface-variant` | `#38485D` | Teks deskripsi, metadata, label sekunder |
| `light-outline` | `#68788F` | Garis tepi tegas / fokus sekunder |
| `light-outline-variant` | `#E2E8F0` | Garis tepi halus kartu, divider, border input |

### Aturan Kontras Wajib (WCAG AA)
- Teks di atas tombol **Kuning Emas (`#F5B700`)** **WAJIB** menggunakan **Deep Navy (`#0F172A`)**, bukan putih.
- Tautan/teks biru pada latar putih dianjurkan memakai `light-secondary` (`#006398`) untuk rasio kontras lebih tinggi; `ocean-blue` (`#0284C7`) digunakan untuk focus ring, ikon dekoratif, dan aksen visual.
- Teks di atas `gold-tint` (`#FEF3C7`) menggunakan `light-tertiary` (`#904D00`) atau `deep-navy` (`#0F172A`).
- Teks di atas `deep-navy` (`#0F172A`) menggunakan `pure-white` (`#FFFFFF`), `pure-white/80`–`pure-white/90`, atau aksen `warm-gold` (`#F5B700`) pada hover/ikon.

```yaml
colors:
  deep-navy: "#0F172A"
  ocean-blue: "#0284C7"
  warm-gold: "#F5B700"
  pure-white: "#FFFFFF"
  soft-gray: "#F8FAFC"
  navy-muted: "#283044"
  ocean-tint: "#E7F2FF"
  gold-tint: "#FEF3C7"
  success: "#047857"
  on-success: "#FFFFFF"
  success-tint: "#ECFDF5"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  error: "#BA1A1A"
  on-error: "#FFFFFF"
  light:
    primary: "#0F172A"
    on-primary: "#FFFFFF"
    primary-container: "#DAE2FD"
    on-primary-container: "#131B2E"
    secondary: "#006398"
    on-secondary: "#FFFFFF"
    secondary-container: "#E7F2FF"
    on-secondary-container: "#001D31"
    tertiary: "#904D00"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#FFEDE3"
    on-tertiary-container: "#2F1500"
    surface: "#FFFFFF"
    surface-container: "#F8FAFC"
    surface-container-high: "#F1F5F9"
    on-surface: "#0F172A"
    on-surface-variant: "#38485D"
    outline: "#68788F"
    outline-variant: "#E2E8F0"
```

---

## 3. Tipografi (Typography)

Hierarki tipografi memadukan **Plus Jakarta Sans** untuk seluruh judul (*display*, *headline*, *title*) yang berkarakter geometris modern dan tegas, dengan **Inter** untuk teks isi (*body*) dan label antarmuka yang sangat terbaca pada informasi akademik maupun jadwal pelatihan.

**Sumber Font (Google Fonts):**
- `Plus Jakarta Sans`: bobot `600`, `700`
- `Inter`: bobot `400`, `500`, `600`, `700`
- Ikon: `Material Symbols Outlined` (`wght 100..700, FILL 0..1`) + SVG logo jangkar maritim kustom

| Token | Family | Size | Weight | Line Height | Letter Spacing | Penggunaan |
| :--- | :--- | :--- | :--- | :--- | :--- | :--- |
| `display-lg` | Plus Jakarta Sans | `48px` | `700` | `56px` | `-0.5px` | Judul hero desktop |
| `display-lg-mobile` | Plus Jakarta Sans | `32px` | `700` | `40px` | `-0.25px` | Judul hero mobile |
| `headline-lg` | Plus Jakarta Sans | `36px` | `700` | `44px` | `-0.25px` | Judul section utama desktop |
| `headline-lg-mobile` | Plus Jakarta Sans | `28px` | `700` | `36px` | `-0.2px` | Judul section utama mobile |
| `headline-md` | Plus Jakarta Sans | `28px` | `700` | `36px` | `-0.2px` | Sub-heading halaman / modal |
| `headline-sm` | Plus Jakarta Sans | `22px` | `600` | `30px` | `0px` | Judul blok sekunder |
| `title-lg` | Plus Jakarta Sans | `20px` | `600` | `28px` | `0px` | Judul kartu & nama merek navbar |
| `title-md` | Plus Jakarta Sans | `16px` | `600` | `24px` | `0px` | Judul item ringkas / subjudul kartu |
| `body-lg` | Inter | `18px` | `400` | `28px` | `0px` | Lead text / subjudul hero |
| `body-md` | Inter | `16px` | `400` | `24px` | `0px` | Paragraf utama |
| `body-sm` | Inter | `14px` | `400` | `20px` | `0px` | Deskripsi kartu, metadata jadwal |
| `label-lg` | Inter | `14px` | `600` | `20px` | `0.1px` | Teks tombol, navigasi utama, nama kapal |
| `label-md` | Inter | `12px` | `600` | `16px` | `0.2px` | Badge status, link top utility bar, kode jadwal |
| `label-sm` | Inter | `12px` | `600` | `16px` | `0.3px` | Badge kategori, indikator sisa kursi |

> **Catatan:** Gunakan kelas `tabular-nums` pada angka statistik, jumlah hasil filter, tanggal jadwal, dan kapasitas/sisa kuota peserta agar sejajar vertikal saat dipindai.

---

## 4. Tata Letak, Grid & Spasi (Layout & Spacing)

Tata letak desktop menggunakan **Fixed-Max-Width Grid** 12 kolom dengan lebar maksimal konten **`1280px`** (`max-w-7xl`) dan padding horizontal lega agar halaman lapang serta mudah dipindai.

| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `gutter-xs` | `4px` | Jarak mikro (ikon ke label dalam badge, label ke input) |
| `gutter-sm` | `8px` | Jarak ikon ke teks, gap antar pill/tombol rapat |
| `gutter-md` | `16px` | Gap antar elemen form/kartu rapat, padding horizontal badge |
| `gutter-lg` | `24px` | Padding dalam kartu (`p-gutter-lg`), gap grid kartu |
| `gutter-xl` | `32px` | Padding horizontal kontainer halaman (`px-gutter-xl` pada desktop) |
| `section` | `64px` | Jarak vertikal section standar (`py-section`) |
| `section-lg` | `80px` | Jarak vertikal section besar / hero (`py-section-lg`) |
| `page-margin` | `32px` | Margin tepi halaman desktop |

### Responsivitas Wajib (360 px Mobile & 1366 px Desktop)
- Pastikan tidak ada *horizontal overflow* pada lebar **360 px** maupun **1366 px** (`max-w-full`, `overflow-x-hidden` bila perlu, gambar `w-full object-cover`, flex wrapping pada filter & tombol).
- Pada layar mobile (`< 1024 px`), navigasi utama menggunakan drawer/hamburger menu (Alpine.js) dan padding horizontal kontainer dapat turun ke `px-gutter-md` (`16px`) agar area konten pada `360 px` tetap lega.
- Grid kartu jadwal & program studi: `grid-cols-1` (mobile) → `md:grid-cols-2` → `lg:grid-cols-3` / `lg:grid-cols-4` sesuai kepadatan konten.

---

## 5. Bentuk, Elevasi & Gerakan (Shapes, Elevation & Motion)

### Border Radius
| Token | Nilai | Penggunaan |
| :--- | :--- | :--- |
| `sm` | `8px` | Input pencarian, dropdown select, tombol reset filter, thumbnail dalam kartu |
| `DEFAULT` / `md` | `12px` | Kartu, tombol CTA utama & sekunder, kontainer ikon logo |
| `lg` | `16px` | Modal detail pelatihan, kontainer besar |
| `xl` | `24px` | Kontainer fitur / hero card khusus |
| `full` | `9999px` | Badge status, badge kategori, pill filter cepat, progress bar kuota, dot indikator |

### Elevasi & Kedalaman
- Gunakan kombinasi **tonal layers** (peralihan latar `#FFFFFF` ↔ `#F8FAFC`) dan bayangan halus bernuansa navy (`shadow-sm`).
- Semua kartu dan panel filter memakai garis tepi tipis `1px solid #E2E8F0` (`border-light-outline-variant`) agar struktur tetap tegas tanpa terlihat berat.
- Bilah navigasi utama menggunakan `sticky top-0 z-40` dengan `border-b-2 border-warm-gold` (`#F5B700`) dan `shadow-sm`.

### Motion & Micro-interaction
| Token | Durasi | Easing | Penggunaan |
| :--- | :--- | :--- | :--- |
| `state-change` | `150ms` | `ease-out` | Transisi warna hover tautan, tombol, dan filter pill |
| `surface-enter` | `250ms` | `cubic-bezier(0.2, 0, 0, 1)` | Munculnya modal detail, dropdown, atau efek masuk permukaan |

> Efek hover pada kartu interaktif hanya mengubah `transform` (`hover:-translate-y-0.5`), warna teks/border, atau `opacity` agar tata letak tidak bergeser (*no layout shift*).

---

## 6. Aturan Komponen (Components)

Implementasi kanonis sticker sheet dari Stitch tersimpan di `design/components/`:
- `design/components/badge.html` — `badge-success`, `badge-status`, `badge-warning`, `badge-numeric`, `badge-dot`
- `design/components/button.html` — `button-primary`, `button-secondary`, `button-primary-disabled`, `button-icon`, `button-with-icon`
- `design/components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- `design/components/typography.html` — `typography-display`, `typography-body`, `typography-label`

> **Catatan Revisi (Revisi 1 & Revisi 2):** Pada file sticker sheet awal (`design/components/button.html`), `button-primary` masih menggunakan latar `bg-light-primary` (`#0F172A`). Pada kedua layar Stitch final hasil Revisi 1 & Revisi 2 (`design/screens/beranda.html` dan `design/screens/pelatihan-bahari.html`), **aturan tombol CTA utama yang aktif** adalah **Kuning Emas (`#F5B700`) dengan teks Deep Navy (`#0F172A`)**.

### 6.1 Top Utility Bar & Sticky Navbar
- **Top Utility Bar:** Latar `bg-deep-navy`, teks `label-md` `pure-white/90` (hover `text-warm-gold`), tautan cepat (*SIAKAD*, *E-Learning*, *Perpustakaan*) serta pengubah bahasa (`ID` / `EN`).
- **Sticky Navbar:** Tinggi `h-20`, latar `#FFFFFF`, garis bawah `border-b-2 border-warm-gold`, `shadow-sm`.
  - Kiri: Logo jangkar dalam kotak `w-11 h-11 rounded-md bg-deep-navy text-warm-gold` + nama *Universitas Maritim* & tagline *Unggul • Disiplin • Bahari*.
  - Tengah: Menu (*Beranda*, *Profil*, *Program Studi*, *Fasilitas*, *Berita & Pengumuman*, *Pelatihan Bahari*); item aktif ditandai `text-light-secondary border-b-2 border-light-secondary`.
  - Kanan: Tombol CTA utama `bg-warm-gold text-deep-navy` berlabel *Jadwal Kapal Latih*.

### 6.2 Tombol (Buttons)
- **Primary CTA (Revisi 1):** `rounded-md bg-warm-gold text-deep-navy font-label text-label-lg px-gutter-lg py-3 shadow-sm hover:bg-light-primary hover:text-pure-white` (pada latar gelap/hero, hover ke `bg-pure-white`).
- **Secondary (di atas terang):** `rounded-md border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container`.
- **Secondary (di atas hero gelap):** `rounded-md border border-pure-white/40 bg-deep-navy/60 text-pure-white hover:bg-pure-white/15`.
- **Reset Filter (Revisi 2):** `rounded-sm border border-light-outline-variant bg-light-surface-container text-light-on-surface hover:bg-light-surface-container-high` dengan ikon `restart_alt` (`whitespace-nowrap`).
- **Focus state wajib:** `focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ocean-blue` (atau `ring-warm-gold` pada tombol kuning).

### 6.3 Badge Status & Kategori
- **Berlangsung:** `bg-success-tint text-success rounded-full` (`#ECFDF5` / `#047857`)
- **Terjadwal:** `bg-light-secondary-container text-light-on-secondary-container rounded-full` (`#E7F2FF` / `#001D31`)
- **Selesai:** `bg-light-surface-container-high text-light-on-surface-variant rounded-full` (`#F1F5F9` / `#38485D`)
- **Akreditasi Unggul / Highlight:** `bg-light-tertiary-container text-light-on-tertiary-container rounded-full`
- **Kategori Pelatihan:** `bg-light-surface-container-high text-light-on-surface-variant font-label text-label-sm rounded-full`
- **Indikator Sisa Kuota (Revisi 2):**
  - Kursi terbatas: `bg-gold-tint text-light-tertiary` (`#FEF3C7` / `#904D00`), label tegas `"Sisa X Kursi"` (`tabular-nums`).
  - Kuota penuh / selesai: badge netral atau error kontras tinggi, label `"Kuota Penuh"`.

### 6.4 Bar Pencarian & Filter (Layar Pelatihan Bahari — Revisi 2)
- Kontainer: `rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm`.
- Grid 12 kolom (`md:grid-cols-12 gap-gutter-md items-end`):
  - Pencarian (`md:col-span-4`) dengan ikon `search` di kiri.
  - Dropdown Kategori (`md:col-span-3`): *Semua Kategori*, *Pelatihan Keselamatan*, *Praktik Pelayaran*, *Sertifikasi*.
  - Dropdown Status (`md:col-span-3`): *Semua Status*, *Terjadwal*, *Berlangsung*, *Selesai*.
  - Tombol **Reset Filter** (`md:col-span-2`).
- Baris bawah (`border-t border-light-outline-variant`): counter jumlah hasil (`tabular-nums`) di kiri + **quick status pills** (*Semua*, *Terjadwal*, *Berlangsung*, *Selesai*) di kanan.

### 6.5 Kartu Jadwal Kapal Latih (Layar Pelatihan Bahari — Revisi 2)
- Struktur: `flex flex-col justify-between h-full rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm`.
- Header kartu: badge kategori (kiri) + badge status (kanan).
- Judul: `font-title text-title-lg text-light-on-surface text-balance`.
- Daftar metadata dengan ikon `Material Symbols Outlined` warna `light-secondary` (`#006398`):
  1. `directions_boat` — nama kapal latih (`font-label text-label-lg text-light-on-surface`)
  2. `calendar_today` — rentang tanggal (`tabular-nums`)
  3. `route` — lokasi dermaga / rute pelayaran
  4. `group` — kuota (`Kuota: X / Y Taruna`) + badge `Sisa Z Kursi` / `Kuota Penuh` + **progress bar tipis** (`h-1.5 w-full rounded-full bg-light-surface-container-high`, bar isi `bg-warm-gold` / `bg-light-secondary` / `bg-success`)
  5. `person` — nama instruktur / perwira pembimbing
- Footer kartu (`border-t border-light-outline-variant pt-gutter-md mt-gutter-lg`): kode jadwal (kiri) + tombol **Detail** berwarna `#F5B700` dengan teks `#0F172A` (kanan).

### 6.6 Modal Detail & Empty State
- **Detail Modal:** Overlay gelap transparan, panel `rounded-lg bg-pure-white border border-light-outline-variant shadow-sm`, tombol tutup `button-icon` (`aria-label="Tutup dialog"`), menampilkan seluruh informasi `maritime_courses` secara terstruktur.
- **Empty State:** Ditampilkan saat pencarian/filter tidak menghasilkan data, lengkap dengan tombol *Reset Filter* untuk memulihkan seluruh jadwal.

### 6.7 Footer
- Latar `bg-deep-navy`, teks `pure-white` / `pure-white/80` (hover `text-warm-gold`), 4 kolom: Identitas & alamat kampus, Tautan Akademik, Tautan Portal, Kontak Resmi & ikon media sosial (`bg-navy-muted text-warm-gold`).

---

## 7. Suara & Strategi Konten (Voice & Content Strategy)

- **Nada bicara:** Berwibawa, profesional, informatif, dan mengundang (akademik modern). Menghindari istilah pemasaran berlebihan.
- **Kapitalisasi:** *Title Case* untuk nama program studi, fasilitas, dan tombol aksi; *Sentence case* untuk subjudul dan deskripsi paragraf.
- **Label aksi:** Spesifik dan berbasis kata kerja, seperti *"Lihat Jadwal Kapal Latih"*, *"Jelajahi Program Studi"*, *"Lihat Semua Jadwal"*, *"Reset Filter"*, *"Detail"*.
- **Angka & tanggal:** Menggunakan format Indonesia (`14 Januari 2027`, `20 Des – 30 Des 2026`, `96%`, `4+`) dengan `tabular-nums`.

---

## 8. Daftar Struktur Layar

### Layar 1: Beranda — Universitas Maritim (`design/screens/beranda.html`)
1. Top Utility Bar (`#0F172A`)
2. Sticky Navbar (garis bawah `#F5B700`, CTA *Jadwal Kapal Latih*)
3. Full-Width Hero Section (foto `hero_maritime_ship.jpg`, overlay gradasi gelap, 2 tombol CTA)
4. Bar Statistik Unggulan 4 Kolom
5. Sambutan Rektor (`rector_portrait.jpg`) & Ringkasan Visi–Misi (2 kolom)
6. Program Studi Unggulan (4 kartu: Nautika, Teknika, Ketatalaksanaan Pelayaran Niaga, Teknologi Kelautan)
7. Fasilitas Kampus (4 kartu bergambar: Simulator Navigasi, Lab Permesinan Kapal, Dermaga Latih, Asrama Taruna)
8. Highlight Pelatihan Bahari & Jadwal Kapal Latih (3 kartu jadwal terdekat + tombol *Lihat Semua Jadwal*)
9. Berita & Pengumuman Kampus (split layout: berita utama `news_cadets.jpg` di kiri + 3 pengumuman akademik di kanan)
10. Footer Dark Navy

### Layar 2: Pelatihan Bahari & Jadwal Kapal Latih (`design/screens/pelatihan-bahari.html`)
1. Top Utility Bar (konsisten)
2. Sticky Navbar (konsisten, menu aktif: *Pelatihan Bahari*)
3. Header Halaman Ringkas + Breadcrumb (*Beranda / Pelatihan Bahari*)
4. Bar Pencarian, Dropdown Kategori, Dropdown Status, Tombol *Reset Filter*, Counter & Quick Status Pills
5. Grid 6 Kartu Jadwal Kapal Latih (dengan indikator sisa kursi & progress bar kuota) + Empty State + Modal Detail
6. Footer Dark Navy (konsisten)
