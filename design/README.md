# Ekspor Desain Google Stitch — Universitas Maritim

Folder ini berisi struktur, token desain, konfigurasi Tailwind, komponen HTML, layar acuan, serta aset gambar yang diekspor langsung dari **Google Stitch MCP**.

- **Proyek Stitch:** `Universitas_Maritim` (`projects/9251875442398632461`)
- **Design System:** `Universitas Maritim — Design System` (`assets/canvas_node_node_10009100253966534030`)
- **Dokumentasi Utama:** [`../DESIGN.md`](../DESIGN.md)
- **Terakhir Diekspor:** 26 Desember 2026

## Struktur Folder

```text
design/
├── README.md                          # Dokumentasi indeks folder desain ini
├── project-manifest.json              # Metadata proyek, layar, komponen, dan aset (tanpa kredensial)
├── tokens.json                        # Token desain terstruktur (warna, tipografi, spasi, radius, motion)
├── tailwind.config.js                 # Konfigurasi Tailwind CSS persis dari Google Stitch
├── components/                        # Sticker sheet komponen kanonis dari Stitch
│   ├── badge.html                     # Varian badge status, numerik, dot
│   ├── button.html                    # Varian tombol primary, secondary, disabled, icon, with-icon
│   ├── card.html                      # Varian kartu elevated, action, interactive
│   └── typography.html                # Contoh skala display, body, label
├── screens/                           # HTML layar final hasil ekspor Stitch (UTF-8, ringan)
│   ├── beranda.html                   # Layar 1: Beranda — Universitas Maritim (1280 × 4669)
│   └── pelatihan-bahari.html          # Layar 2: Pelatihan Bahari & Jadwal Kapal Latih (1280 × 1735)
├── images/                            # 7 aset gambar JPEG yang diekstrak dari layar Beranda
│   ├── hero_maritime_ship.jpg         # Foto latar hero kapal latih & kampus tepi laut
│   ├── rector_portrait.jpg            # Potret Rektor Universitas Maritim
│   ├── facility_simulator.jpg         # Simulator Navigasi Bridge 360°
│   ├── facility_engine_lab.jpg        # Laboratorium Permesinan Kapal
│   ├── facility_pier.jpg              # Dermaga Latih
│   ├── facility_dormitory.jpg         # Asrama Taruna
│   └── news_cadets.jpg                # Foto berita utama taruna di geladak kapal latih
└── assets/
    └── stitch-canvas-preview.png      # Pratinjau kanvas proyek Google Stitch (2560 × 1600)
```

## Catatan Penggunaan
- File `screens/beranda.html` sudah dibersihkan dari inline base64 agar ringan dan langsung mereferensikan `../images/*.jpg`.
- Untuk implementasi **Laravel 13 + Blade + Tailwind CSS + Alpine.js**, selalu rujuk [`../DESIGN.md`](../DESIGN.md) karena mencakup penyesuaian akhir Revisi 1 (CTA utama kuning emas `#F5B700` dengan teks `#0F172A`) dan Revisi 2 (tombol *Reset Filter* & indikator sisa kuota peserta).
- Tidak ada API key, `.env`, atau URL bertanda tangan sementara yang disimpan di dalam folder ini.
