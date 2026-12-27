@extends('layouts.public')

@section('title', 'Beranda — Universitas Maritim')
@section('description', 'Portal Resmi Universitas Maritim — pusat informasi akademik, profil institusi, serta layanan Pelatihan Bahari dan Jadwal Kapal Latih.')

@section('content')
    <!-- 3. Hero Section -->
    <section id="beranda" class="relative bg-deep-navy overflow-hidden">
        <div class="absolute inset-0">
            <img src="{{ asset('images/hero_maritime_ship.jpg') }}" alt="Kapal latih dan kawasan kampus tepi laut Universitas Maritim" class="w-full h-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-r from-deep-navy/95 via-deep-navy/80 to-deep-navy/35"></div>
        </div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-gutter-xl py-20 sm:py-24 lg:py-32">
            <div class="max-w-2xl flex flex-col gap-gutter-lg">
                <div class="inline-flex items-center gap-gutter-sm self-start rounded-full bg-navy-muted/90 border border-pure-white/15 px-gutter-md py-gutter-xs max-w-full">
                    <span class="w-2 h-2 rounded-full bg-warm-gold shrink-0" aria-hidden="true"></span>
                    <span class="font-label text-label-md text-pure-white">Penerimaan Taruna &amp; Mahasiswa Baru 2027/2028</span>
                </div>
                <h1 class="font-display text-display-lg-mobile sm:text-display-lg text-pure-white text-balance">
                    Mencetak Pelaut &amp; Insinyur Maritim Berdaya Saing Global
                </h1>
                <p class="font-body text-body-md sm:text-body-lg text-pure-white/90 text-pretty max-w-xl">
                    Memadukan kurikulum berbasis standar internasional IMO STCW, simulator navigasi mutakhir, serta praktik pelayaran langsung di atas kapal latih aktif.
                </p>
                <div class="flex flex-wrap items-center gap-gutter-md pt-gutter-sm">
                    <a href="{{ route('pelatihan-bahari') }}#daftar-jadwal" class="inline-flex items-center justify-center gap-gutter-sm rounded-md bg-warm-gold px-gutter-lg py-gutter-md font-label text-label-lg text-deep-navy shadow-sm transition-colors duration-state-change hover:bg-pure-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-warm-gold focus-visible:ring-offset-2 focus-visible:ring-offset-deep-navy">
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">calendar_month</span>
                        <span>Lihat Jadwal Kapal Latih</span>
                    </a>
                    <a href="#program-studi" class="inline-flex items-center justify-center gap-gutter-sm rounded-md border border-pure-white/40 bg-deep-navy/60 px-gutter-lg py-gutter-md font-label text-label-lg text-pure-white transition-colors duration-state-change hover:bg-pure-white/15 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-pure-white focus-visible:ring-offset-2 focus-visible:ring-offset-deep-navy">
                        <span>Jelajahi Program Studi</span>
                        <span class="material-symbols-outlined text-title-lg" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Statistik Unggulan -->
    <section aria-label="Statistik unggulan kampus" class="bg-light-surface border-b border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-gutter-xl py-gutter-xl">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-gutter-lg">
                <div class="flex items-center gap-gutter-md rounded-md bg-light-surface-container border border-light-outline-variant p-gutter-lg">
                    <div class="w-12 h-12 rounded-md bg-warm-gold text-deep-navy flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">workspace_premium</span>
                    </div>
                    <div>
                        <p class="font-headline text-headline-sm text-light-on-surface tabular-nums">Unggul</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant text-balance">Akreditasi Institusi BAN-PT</p>
                    </div>
                </div>
                <div class="flex items-center gap-gutter-md rounded-md bg-light-surface-container border border-light-outline-variant p-gutter-lg">
                    <div class="w-12 h-12 rounded-md bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">school</span>
                    </div>
                    <div>
                        <p class="font-headline text-headline-sm text-light-on-surface tabular-nums">4+ Prodi</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Program Studi Maritim Terpadu</p>
                    </div>
                </div>
                <div class="flex items-center gap-gutter-md rounded-md bg-light-surface-container border border-light-outline-variant p-gutter-lg">
                    <div class="w-12 h-12 rounded-md bg-success-tint text-success flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">trending_up</span>
                    </div>
                    <div>
                        <p class="font-headline text-headline-sm text-light-on-surface tabular-nums">96%</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Serapan Kerja Industri Pelayaran</p>
                    </div>
                </div>
                <div class="flex items-center gap-gutter-md rounded-md bg-light-surface-container border border-light-outline-variant p-gutter-lg">
                    <div class="w-12 h-12 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-headline-md" aria-hidden="true">sailing</span>
                    </div>
                    <div>
                        <p class="font-headline text-headline-sm text-light-on-surface tabular-nums">3 Kapal</p>
                        <p class="font-body text-body-sm text-light-on-surface-variant">Kapal Latih Aktif Beroperasi</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Sambutan Rektor & Visi Misi -->
    <section id="profil" class="bg-light-surface py-section-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-gutter-xl">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-center">
                <div class="lg:col-span-5">
                    <div class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container shadow-sm">
                        <img src="{{ asset('images/rector_portrait.jpg') }}" alt="Prof. Dr. Capt. Hendra Wijaya, M.Mar., Rektor Universitas Maritim" class="w-full h-80 sm:h-96 object-cover object-top">
                        <div class="p-gutter-lg bg-deep-navy text-pure-white">
                            <p class="font-title text-title-lg text-pure-white">Prof. Dr. Capt. Hendra Wijaya, M.Mar.</p>
                            <p class="font-body text-body-sm text-pure-white/80 mt-gutter-xs">Rektor Universitas Maritim</p>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-7 flex flex-col gap-gutter-lg">
                    <div>
                        <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Sambutan Rektor</span>
                        <h2 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface mt-gutter-xs text-balance">
                            Menjawab Tantangan Maritim Masa Depan dengan Integritas &amp; Keahlian
                        </h2>
                    </div>
                    <p class="font-body text-body-md sm:text-body-lg text-light-on-surface-variant text-pretty">
                        "Sebagai negara kepulauan terbesar di dunia, Indonesia membutuhkan perwira pelayaran niaga dan insinyur kelautan yang tidak hanya tangguh secara teknis, tetapi juga adaptif terhadap digitalisasi armada, dekarbonisasi maritim, dan tata kelola pelabuhan modern."
                    </p>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg pt-gutter-sm">
                        <div class="rounded-md bg-light-surface-container border border-light-outline-variant p-gutter-lg">
                            <div class="flex items-center gap-gutter-sm mb-gutter-sm">
                                <span class="material-symbols-outlined text-title-lg text-light-secondary" aria-hidden="true">visibility</span>
                                <h3 class="font-title text-title-md text-light-on-surface">Visi Kampus</h3>
                            </div>
                            <p class="font-body text-body-sm text-light-on-surface-variant text-pretty">
                                Menjadi pusat unggulan pendidikan tinggi kemaritiman dan riset kelautan bertaraf internasional pada tahun 2035.
                            </p>
                        </div>
                        <div class="rounded-md bg-light-surface-container border border-light-outline-variant p-gutter-lg">
                            <div class="flex items-center gap-gutter-sm mb-gutter-sm">
                                <span class="material-symbols-outlined text-title-lg text-warm-gold" aria-hidden="true">flag</span>
                                <h3 class="font-title text-title-md text-light-on-surface">Misi Utama</h3>
                            </div>
                            <ul class="font-body text-body-sm text-light-on-surface-variant flex flex-col gap-gutter-xs list-disc pl-5">
                                <li>Pendidikan vokasi &amp; akademik berstandar IMO.</li>
                                <li>Riset terapan teknologi perkapalan &amp; logistik laut.</li>
                                <li>Kemitraan strategis bersama industri pelayaran global.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 6. Program Studi Unggulan -->
    <section id="program-studi" class="bg-light-surface-container py-section-lg border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
                <div class="max-w-2xl">
                    <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Akademik &amp; Vokasi</span>
                    <h2 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface mt-gutter-xs">Program Studi Unggulan</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-sm text-pretty">
                        Kurikulum terakreditasi nasional dan diakui oleh Direktorat Jenderal Perhubungan Laut serta badan klasifikasi maritim.
                    </p>
                </div>
                <a href="{{ route('pelatihan-bahari') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-secondary hover:text-light-primary transition-colors duration-state-change shrink-0">
                    <span>Lihat Jadwal Praktik</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                <article class="group flex flex-col justify-between h-full rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm transition-transform duration-state-change hover:-translate-y-0.5">
                    <div>
                        <div class="w-12 h-12 rounded-md bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center mb-gutter-md">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">explore</span>
                        </div>
                        <span class="inline-block rounded-full bg-light-surface-container-high px-gutter-sm py-0.5 font-label text-label-sm text-light-on-surface-variant mb-gutter-sm">D-IV • ANT-III</span>
                        <h3 class="font-title text-title-lg text-light-on-surface group-hover:text-light-secondary transition-colors duration-state-change">Nautika</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-sm text-pretty">Pendidikan perwira dek kapal niaga yang menguasai navigasi elektronik, olah gerak kapal, dan hukum maritim internasional.</p>
                    </div>
                    <div class="pt-gutter-md mt-gutter-lg border-t border-light-outline-variant flex items-center justify-between text-light-secondary">
                        <span class="font-label text-label-md">Lihat Kurikulum</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </div>
                </article>

                <article class="group flex flex-col justify-between h-full rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm transition-transform duration-state-change hover:-translate-y-0.5">
                    <div>
                        <div class="w-12 h-12 rounded-md bg-light-tertiary-container text-light-on-tertiary-container flex items-center justify-center mb-gutter-md">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">precision_manufacturing</span>
                        </div>
                        <span class="inline-block rounded-full bg-light-surface-container-high px-gutter-sm py-0.5 font-label text-label-sm text-light-on-surface-variant mb-gutter-sm">D-IV • ATT-III</span>
                        <h3 class="font-title text-title-lg text-light-on-surface group-hover:text-light-secondary transition-colors duration-state-change">Teknika</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-sm text-pretty">Mencetak perwira mesin kapal yang ahli dalam sistem propulsi diesel, otomasi permesinan, dan efisiensi energi armada.</p>
                    </div>
                    <div class="pt-gutter-md mt-gutter-lg border-t border-light-outline-variant flex items-center justify-between text-light-secondary">
                        <span class="font-label text-label-md">Lihat Kurikulum</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </div>
                </article>

                <article class="group flex flex-col justify-between h-full rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm transition-transform duration-state-change hover:-translate-y-0.5">
                    <div>
                        <div class="w-12 h-12 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center mb-gutter-md">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">local_shipping</span>
                        </div>
                        <span class="inline-block rounded-full bg-light-surface-container-high px-gutter-sm py-0.5 font-label text-label-sm text-light-on-surface-variant mb-gutter-sm">S1 • Logistik Laut</span>
                        <h3 class="font-title text-title-lg text-light-on-surface group-hover:text-light-secondary transition-colors duration-state-change">Ketatalaksanaan Pelayaran Niaga</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-sm text-pretty">Fokus pada manajemen kepelabuhanan, rantai pasok maritim, kepabeanan, dan operasional bisnis pelayaran global.</p>
                    </div>
                    <div class="pt-gutter-md mt-gutter-lg border-t border-light-outline-variant flex items-center justify-between text-light-secondary">
                        <span class="font-label text-label-md">Lihat Kurikulum</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </div>
                </article>

                <article class="group flex flex-col justify-between h-full rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm transition-transform duration-state-change hover:-translate-y-0.5">
                    <div>
                        <div class="w-12 h-12 rounded-md bg-success-tint text-success flex items-center justify-center mb-gutter-md">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">waves</span>
                        </div>
                        <span class="inline-block rounded-full bg-light-surface-container-high px-gutter-sm py-0.5 font-label text-label-sm text-light-on-surface-variant mb-gutter-sm">S1 • Rekayasa Laut</span>
                        <h3 class="font-title text-title-lg text-light-on-surface group-hover:text-light-secondary transition-colors duration-state-change">Teknologi Kelautan</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-sm text-pretty">Mengembangkan desain struktur lepas pantai, arsitektur perkapalan modern, dan sistem energi terbarukan kelautan.</p>
                    </div>
                    <div class="pt-gutter-md mt-gutter-lg border-t border-light-outline-variant flex items-center justify-between text-light-secondary">
                        <span class="font-label text-label-md">Lihat Kurikulum</span>
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- 7. Fasilitas Kampus -->
    <section id="fasilitas" class="bg-light-surface py-section-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-gutter-xl">
            <div class="max-w-2xl mb-gutter-xl">
                <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Sarana &amp; Prasarana</span>
                <h2 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface mt-gutter-xs">Fasilitas Kampus</h2>
                <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-sm text-pretty">Lingkungan belajar berbasis simulasi dan praktik lapangan untuk membiasakan taruna dengan standar kerja di laut maupun darat.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-gutter-lg items-stretch">
                <article class="flex flex-col h-full rounded-md border border-light-outline-variant bg-light-surface overflow-hidden shadow-sm">
                    <img src="{{ asset('images/facility_simulator.jpg') }}" alt="Ruang Simulator Navigasi Bridge 360 derajat" class="w-full h-44 object-cover">
                    <div class="p-gutter-lg flex flex-col flex-1">
                        <h3 class="font-title text-title-lg text-light-on-surface">Simulator Navigasi</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-sm text-pretty">Full-mission bridge simulator 360° dengan konsol ECDIS, radar ARPA, dan skenario cuaca ekstrem.</p>
                    </div>
                </article>
                <article class="flex flex-col h-full rounded-md border border-light-outline-variant bg-light-surface overflow-hidden shadow-sm">
                    <img src="{{ asset('images/facility_engine_lab.jpg') }}" alt="Laboratorium Permesinan Kapal dengan mesin diesel dan panel kontrol" class="w-full h-44 object-cover">
                    <div class="p-gutter-lg flex flex-col flex-1">
                        <h3 class="font-title text-title-lg text-light-on-surface">Lab Permesinan Kapal</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-sm text-pretty">Bengkel mesin induk kapal, sistem kelistrikan kelautan, serta ruang kendali mesin terintegrasi.</p>
                    </div>
                </article>
                <article class="flex flex-col h-full rounded-md border border-light-outline-variant bg-light-surface overflow-hidden shadow-sm">
                    <img src="{{ asset('images/facility_pier.jpg') }}" alt="Dermaga Latih Universitas Maritim dengan perahu praktik taruna" class="w-full h-44 object-cover">
                    <div class="p-gutter-lg flex flex-col flex-1">
                        <h3 class="font-title text-title-lg text-light-on-surface">Dermaga Latih</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-sm text-pretty">Pangkalan sandar kapal latih kampus, sekoci penyelamat, dan area praktik keselamatan bahari.</p>
                    </div>
                </article>
                <article class="flex flex-col h-full rounded-md border border-light-outline-variant bg-light-surface overflow-hidden shadow-sm">
                    <img src="{{ asset('images/facility_dormitory.jpg') }}" alt="Gedung Asrama Taruna Universitas Maritim yang bersih dan modern" class="w-full h-44 object-cover">
                    <div class="p-gutter-lg flex flex-col flex-1">
                        <h3 class="font-title text-title-lg text-light-on-surface">Asrama Taruna</h3>
                        <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-sm text-pretty">Hunian terpadu berkapasitas 1.200 taruna untuk pembinaan karakter, kedisiplinan, dan kebugaran fisik.</p>
                    </div>
                </article>
            </div>
        </div>
    </section>

    <!-- 8. Highlight 3 Jadwal Kapal Latih (Dinamis dari database) -->
    <section id="pelatihan-bahari" class="bg-light-surface-container py-section-lg border-y border-light-outline-variant">
        <div class="max-w-7xl mx-auto px-4 sm:px-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
                <div class="max-w-2xl">
                    <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Operasional Armada</span>
                    <h2 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface mt-gutter-xs">Pelatihan Bahari &amp; Jadwal Kapal Latih</h2>
                    <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-sm text-pretty">Pantau jadwal pelayaran praktik taruna, diklat kepelautan, dan penugasan kapal latih terdekat.</p>
                </div>
                <a href="{{ route('pelatihan-bahari') }}#daftar-jadwal" class="inline-flex items-center justify-center gap-gutter-sm rounded-md bg-warm-gold px-gutter-lg py-3 font-label text-label-lg text-deep-navy shadow-sm transition-colors duration-state-change hover:bg-light-primary hover:text-pure-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-warm-gold shrink-0">
                    <span>Lihat Semua Jadwal</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            @forelse ($highlightCourses as $course)
                @php
                    $badgeClass = match ($course->status) {
                        'Berlangsung' => 'bg-success-tint text-success',
                        'Terjadwal' => 'bg-light-secondary-container text-light-on-secondary-container',
                        default => 'bg-light-surface-container-high text-light-on-surface-variant',
                    };
                @endphp
                <article class="flex flex-col justify-between h-full rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-gutter-sm mb-gutter-md">
                            <span role="status" class="inline-flex items-center gap-gutter-xs rounded-full {{ $badgeClass }} px-gutter-md py-gutter-xs font-label text-label-md">{{ $course->status }}</span>
                            <span class="font-label text-label-md text-light-on-surface-variant tabular-nums">{{ $course->rentang_tanggal }}</span>
                        </div>
                        <h3 class="font-title text-title-lg text-light-on-surface text-balance">{{ $course->judul }}</h3>
                        <div class="mt-gutter-md flex flex-col gap-gutter-sm">
                            <div class="flex items-center gap-gutter-sm text-light-on-surface-variant">
                                <span class="material-symbols-outlined text-title-md text-light-secondary shrink-0" aria-hidden="true">directions_boat</span>
                                <span class="font-body text-body-sm">{{ $course->kapal_latih }}</span>
                            </div>
                            <div class="flex items-center gap-gutter-sm text-light-on-surface-variant">
                                <span class="material-symbols-outlined text-title-md text-light-secondary shrink-0" aria-hidden="true">route</span>
                                <span class="font-body text-body-sm">{{ $course->lokasi }}</span>
                            </div>
                        </div>
                    </div>
                    <footer class="pt-gutter-md mt-gutter-lg border-t border-light-outline-variant flex items-center justify-between gap-2">
                        <span class="font-label text-label-md text-light-on-surface-variant tabular-nums">{{ $course->peserta_terdaftar }} / {{ $course->kuota_maksimal }} Peserta</span>
                        <a href="{{ route('pelatihan-bahari', ['kode' => $course->kode_jadwal]) }}#daftar-jadwal" class="font-label text-label-md text-light-secondary hover:underline">Detail Pelayaran</a>
                    </footer>
                </article>
            @empty
                <div class="rounded-md border border-dashed border-light-outline bg-light-surface p-gutter-xl text-center">
                    <p class="font-body text-body-md text-light-on-surface-variant">Belum ada jadwal kapal latih yang dipublikasikan.</p>
                </div>
            @endforelse
        </div>
    </section>

    <!-- 9. Berita & Pengumuman Kampus -->
    <section id="berita" class="bg-light-surface py-section-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-gutter-xl">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-gutter-md mb-gutter-xl">
                <div>
                    <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Informasi Terkini</span>
                    <h2 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface mt-gutter-xs">Berita &amp; Pengumuman Kampus</h2>
                </div>
                <a href="#berita" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-secondary hover:text-light-primary transition-colors duration-state-change">
                    <span>Arsip Berita &amp; Pengumuman</span>
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-stretch">
                <article class="lg:col-span-7 flex flex-col rounded-md border border-light-outline-variant bg-light-surface overflow-hidden shadow-sm">
                    <img src="{{ asset('images/news_cadets.jpg') }}" alt="Taruna Universitas Maritim mengikuti pelatihan navigasi di geladak kapal latih" class="w-full h-64 sm:h-72 object-cover">
                    <div class="p-gutter-lg sm:p-gutter-xl flex flex-col flex-1 justify-between">
                        <div>
                            <div class="flex flex-wrap items-center gap-gutter-md mb-gutter-sm">
                                <span class="inline-flex items-center rounded-full bg-light-secondary-container px-gutter-md py-gutter-xs font-label text-label-md text-light-on-secondary-container">Kemitraan Industri</span>
                                <span class="font-label text-label-md text-light-on-surface-variant tabular-nums">22 Desember 2026</span>
                            </div>
                            <h3 class="font-headline text-headline-sm text-light-on-surface text-balance">Universitas Maritim Resmikan Kerja Sama Penyerapan Lulusan dengan 14 Perusahaan Pelayaran Internasional</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-md text-pretty">Program rekrutmen langsung dan penempatan praktik laut (PRALA) bagi taruna semester akhir resmi diperluas guna menjamin kesiapan kerja lulusan di armada niaga global.</p>
                        </div>
                        <div class="pt-gutter-lg mt-gutter-lg border-t border-light-outline-variant">
                            <a href="#berita" class="inline-flex items-center gap-gutter-xs font-label text-label-lg text-light-secondary hover:text-light-primary transition-colors duration-state-change">
                                <span>Baca Berita Selengkapnya</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </div>
                </article>

                <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                    <a href="#pengumuman-1" class="group rounded-md border border-light-outline-variant bg-light-surface-container p-gutter-lg transition-colors duration-state-change hover:bg-light-surface">
                        <div class="flex flex-wrap items-center justify-between gap-gutter-sm mb-gutter-xs">
                            <span class="font-label text-label-md text-light-secondary">Akademik</span>
                            <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">24 Des 2026</span>
                        </div>
                        <h4 class="font-title text-title-md text-light-on-surface group-hover:text-light-secondary transition-colors duration-state-change text-balance">Jadwal Pendaftaran Ujian Kompetensi STCW Gelombang Januari 2027</h4>
                        <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">Pendaftaran dibuka bagi taruna Nautika dan Teknika yang telah menyelesaikan praktik laut minimum.</p>
                    </a>
                    <a href="{{ route('pelatihan-bahari') }}" class="group rounded-md border border-light-outline-variant bg-light-surface-container p-gutter-lg transition-colors duration-state-change hover:bg-light-surface">
                        <div class="flex flex-wrap items-center justify-between gap-gutter-sm mb-gutter-xs">
                            <span class="font-label text-label-md text-warning">Kemaritiman</span>
                            <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">19 Des 2026</span>
                        </div>
                        <h4 class="font-title text-title-md text-light-on-surface group-hover:text-light-secondary transition-colors duration-state-change text-balance">Pembukaan Pendaftaran Praktik Pelayaran Kapal Latih Semester Genap</h4>
                        <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">Kuota terbatas untuk pelayaran navigasi pesisir dan diklat keselamatan dasar di armada kampus.</p>
                    </a>
                    <a href="#pengumuman-3" class="group rounded-md border border-light-outline-variant bg-light-surface-container p-gutter-lg transition-colors duration-state-change hover:bg-light-surface">
                        <div class="flex flex-wrap items-center justify-between gap-gutter-sm mb-gutter-xs">
                            <span class="font-label text-label-md text-success">Beasiswa</span>
                            <span class="font-label text-label-sm text-light-on-surface-variant tabular-nums">16 Des 2026</span>
                        </div>
                        <h4 class="font-title text-title-md text-light-on-surface group-hover:text-light-secondary transition-colors duration-state-change text-balance">Pendaftaran Beasiswa Ikatan Dinas Mitra Industri Maritim 2027</h4>
                        <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">Terbuka bagi mahasiswa berprestasi Program Studi Nautika, Teknika, dan Teknologi Kelautan.</p>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
