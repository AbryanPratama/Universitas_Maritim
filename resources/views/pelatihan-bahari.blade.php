@extends('layouts.public')

@section('title', 'Pelatihan Bahari & Jadwal Kapal Latih — Universitas Maritim')
@section('description', 'Pelatihan Bahari & Jadwal Kapal Latih Universitas Maritim — cari dan filter jadwal pelatihan, kapal latih, kuota peserta, serta detail pelaksanaan.')

@section('content')
    <div x-data="scheduleApp(@js($courses), @js($initialFilters))" @keydown.escape.window="selected && closeDetail()">
        <!-- 3. Page Header & Breadcrumb -->
        <section class="bg-light-surface border-b border-light-outline-variant py-gutter-xl">
            <div class="max-w-7xl mx-auto px-4 sm:px-gutter-xl">
                <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm mb-gutter-md flex-wrap">
                    <a href="{{ route('beranda') }}" class="font-label text-label-md text-light-on-surface-variant hover:text-light-secondary transition-colors duration-state-change">Beranda</a>
                    <span class="material-symbols-outlined text-body-sm text-light-on-surface-variant" aria-hidden="true">chevron_right</span>
                    <span class="font-label text-label-md text-light-secondary" aria-current="page">Pelatihan Bahari</span>
                </nav>

                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-gutter-lg">
                    <div class="max-w-3xl">
                        <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface text-balance">Pelatihan Bahari &amp; Jadwal Kapal Latih</h1>
                        <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-sm text-pretty">Informasi lengkap jadwal pelayaran praktik taruna, diklat keselamatan laut berstandar STCW, dan sertifikasi kepelautan di seluruh armada kapal latih Universitas Maritim.</p>
                    </div>
                    <div class="flex items-center gap-gutter-md shrink-0">
                        <div class="rounded-md bg-light-surface-container border border-light-outline-variant px-gutter-md py-gutter-sm flex items-center gap-gutter-sm">
                            <span class="w-2.5 h-2.5 rounded-full bg-success shrink-0" aria-hidden="true"></span>
                            <span class="font-label text-label-md text-light-on-surface tabular-nums" x-text="courses.length + ' Jadwal Tersedia'">{{ $courses->count() }} Jadwal Tersedia</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <main class="flex-1 bg-light-surface-container">
            <!-- 4. Search & Filter Bar -->
            <section aria-label="Pencarian dan filter jadwal" class="pt-gutter-xl pb-gutter-lg">
                <div class="max-w-7xl mx-auto px-4 sm:px-gutter-xl">
                    <div class="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm">
                        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
                            <div class="md:col-span-4">
                                <label for="search-input" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Cari Pelatihan atau Kapal Latih</label>
                                <div class="relative">
                                    <span class="material-symbols-outlined text-title-md text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
                                    <input id="search-input" x-model="q" type="search" placeholder="Contoh: Navigasi, BST, KM Latih Nusantara 01..." class="w-full rounded-sm border border-light-outline-variant bg-light-surface pl-10 pr-gutter-md py-2.5 font-body text-body-sm text-light-on-surface placeholder:text-light-on-surface-variant focus:border-ocean-blue focus:ring-ocean-blue">
                                </div>
                            </div>
                            <div class="md:col-span-3">
                                <label for="category-filter" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Kategori Pelatihan</label>
                                <select id="category-filter" x-model="kategori" class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue">
                                    <option value="Semua">Semua Kategori</option>
                                    <template x-for="item in kategoriOptions" :key="item">
                                        <option :value="item" x-text="item"></option>
                                    </template>
                                </select>
                            </div>
                            <div class="md:col-span-3">
                                <label for="status-filter" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Status Pelaksanaan</label>
                                <select id="status-filter" x-model="status" class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue">
                                    <option value="Semua">Semua Status</option>
                                    <template x-for="item in ['Terjadwal', 'Berlangsung', 'Selesai']" :key="item">
                                        <option :value="item" x-text="item"></option>
                                    </template>
                                </select>
                            </div>
                            <div class="md:col-span-2">
                                <button type="button" @click="resetFilters()" class="w-full inline-flex items-center justify-center gap-gutter-xs rounded-sm border border-light-outline-variant bg-light-surface-container px-gutter-md py-2.5 font-label text-label-md text-light-on-surface hover:bg-light-surface-container-high transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ocean-blue whitespace-nowrap">
                                    <span class="material-symbols-outlined text-title-md text-light-on-surface-variant" aria-hidden="true">restart_alt</span>
                                    <span>Reset Filter</span>
                                </button>
                            </div>
                        </div>

                        <div class="mt-gutter-lg pt-gutter-md border-t border-light-outline-variant flex flex-col sm:flex-row sm:items-center justify-between gap-gutter-md">
                            <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums" aria-live="polite">
                                Menampilkan <span x-text="filtered.length" class="font-semibold">{{ $courses->count() }}</span> dari <span x-text="courses.length">{{ $courses->count() }}</span> jadwal pelatihan bahari
                            </p>
                            <div class="flex flex-wrap items-center gap-gutter-sm" role="group" aria-label="Filter cepat status">
                                <template x-for="option in statusOptions" :key="option">
                                    <button type="button" @click="setStatus(option)" :aria-pressed="(status === option).toString()" :class="status === option
                                        ? 'bg-light-primary text-light-on-primary'
                                        : 'bg-light-surface-container border border-light-outline-variant text-light-on-surface-variant hover:text-light-on-surface'" class="rounded-full px-gutter-md py-1 font-label text-label-md transition-colors duration-state-change" x-text="option"></button>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 5. Daftar Kartu Jadwal -->
            <section id="daftar-jadwal" aria-label="Daftar jadwal pelatihan bahari" class="pb-section-lg">
                <div class="max-w-7xl mx-auto px-4 sm:px-gutter-xl">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-gutter-lg items-stretch">
                        <template x-for="course in filtered" :key="course.id">
                            <article class="flex flex-col justify-between h-full rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm">
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-gutter-sm mb-gutter-md">
                                        <span class="inline-flex items-center rounded-full bg-light-surface-container-high px-gutter-md py-gutter-xs font-label text-label-sm text-light-on-surface-variant" x-text="course.kategori"></span>
                                        <span role="status" :class="statusBadgeClass(course.status)" class="inline-flex items-center rounded-full px-gutter-md py-gutter-xs font-label text-label-md" x-text="course.status"></span>
                                    </div>
                                    <h2 class="font-title text-title-lg text-light-on-surface text-balance" x-text="course.judul"></h2>
                                    <div class="mt-gutter-md flex flex-col gap-gutter-sm">
                                        <div class="flex items-center gap-gutter-sm">
                                            <span class="material-symbols-outlined text-title-md text-light-secondary shrink-0" aria-hidden="true">directions_boat</span>
                                            <span class="font-label text-label-lg text-light-on-surface" x-text="course.kapal_latih"></span>
                                        </div>
                                        <div class="flex items-center gap-gutter-sm">
                                            <span class="material-symbols-outlined text-title-md text-light-secondary shrink-0" aria-hidden="true">calendar_today</span>
                                            <span class="font-body text-body-sm tabular-nums text-light-on-surface-variant" x-text="course.rentang_tanggal"></span>
                                        </div>
                                        <div class="flex items-center gap-gutter-sm">
                                            <span class="material-symbols-outlined text-title-md text-light-secondary shrink-0" aria-hidden="true">route</span>
                                            <span class="font-body text-body-sm text-light-on-surface-variant" x-text="course.lokasi"></span>
                                        </div>
                                        <div class="flex flex-col gap-1.5">
                                            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                                                <div class="flex items-center gap-gutter-sm text-light-on-surface-variant">
                                                    <span class="material-symbols-outlined text-title-md text-light-secondary shrink-0" aria-hidden="true">group</span>
                                                    <span class="font-body text-body-sm tabular-nums">
                                                        Kuota: <span x-text="course.peserta_terdaftar"></span> / <span x-text="course.kuota_maksimal"></span> Taruna
                                                    </span>
                                                </div>
                                                <span :class="quotaBadgeClass(course)" class="inline-flex items-center rounded-full px-2 py-0.5 font-label text-label-sm tabular-nums" x-text="sisaLabel(course)"></span>
                                            </div>
                                            <div class="h-1.5 w-full rounded-full bg-light-surface-container-high overflow-hidden" role="progressbar" :aria-valuenow="course.peserta_terdaftar" aria-valuemin="0" :aria-valuemax="course.kuota_maksimal" :aria-label="'Kuota terisi ' + course.peserta_terdaftar + ' dari ' + course.kuota_maksimal">
                                                <div class="h-full rounded-full" :class="progressBarClass(course)" :style="'width: ' + course.persentase_terisi + '%'"></div>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-gutter-sm" x-show="course.instruktur">
                                            <span class="material-symbols-outlined text-title-md text-light-secondary shrink-0" aria-hidden="true">person</span>
                                            <span class="font-body text-body-sm text-light-on-surface-variant" x-text="course.instruktur"></span>
                                        </div>
                                    </div>
                                </div>
                                <footer class="pt-gutter-md mt-gutter-lg border-t border-light-outline-variant flex flex-wrap items-center justify-between gap-gutter-sm">
                                    <span class="font-label text-label-md text-light-on-surface-variant">Kode: <span x-text="course.kode_jadwal"></span></span>
                                    <button type="button" @click="openDetail(course)" class="inline-flex items-center gap-gutter-xs rounded-sm bg-warm-gold px-gutter-md py-gutter-sm font-label text-label-md text-deep-navy hover:bg-light-primary hover:text-pure-white transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-warm-gold">
                                        <span>Detail</span>
                                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
                                    </button>
                                </footer>
                            </article>
                        </template>

                        <!-- Empty State -->
                        <div x-show="filtered.length === 0" x-cloak class="md:col-span-2 lg:col-span-3 rounded-md border border-dashed border-light-outline bg-light-surface p-gutter-xl text-center flex flex-col items-center gap-gutter-md">
                            <div class="w-14 h-14 rounded-full bg-light-surface-container-high flex items-center justify-center text-light-on-surface-variant">
                                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">search_off</span>
                            </div>
                            <div>
                                <h2 class="font-title text-title-lg text-light-on-surface">Jadwal Tidak Ditemukan</h2>
                                <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">Coba gunakan kata kunci lain atau atur ulang filter kategori dan status pelatihan.</p>
                            </div>
                            <button type="button" @click="resetFilters()" class="inline-flex items-center justify-center gap-gutter-xs rounded-sm border border-light-outline-variant bg-light-surface-container px-gutter-md py-gutter-sm font-label text-label-md text-light-on-surface hover:bg-light-surface-container-high transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ocean-blue">
                                <span class="material-symbols-outlined text-title-md text-light-on-surface-variant" aria-hidden="true">restart_alt</span>
                                <span>Reset Filter</span>
                            </button>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- 6. Modal Detail Pelatihan -->
        <div x-show="selected !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-deep-navy/70 p-gutter-md overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="modal-title" @click.self="closeDetail()">
            <template x-if="selected">
                <div class="w-full max-w-2xl rounded-lg bg-pure-white border border-light-outline-variant shadow-sm p-gutter-lg sm:p-gutter-xl my-auto max-h-[90vh] overflow-y-auto">
                    <div class="flex items-start justify-between gap-gutter-md">
                        <div class="min-w-0">
                            <span x-text="selected.kategori" class="font-label text-label-md text-light-secondary uppercase tracking-wider"></span>
                            <h2 id="modal-title" x-text="selected.judul" class="font-headline text-headline-sm text-light-on-surface mt-gutter-xs"></h2>
                        </div>
                        <button id="close-detail-modal" type="button" @click="closeDetail()" aria-label="Tutup detail jadwal" class="inline-flex items-center justify-center w-9 h-9 rounded-sm border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ocean-blue shrink-0">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
                        </button>
                    </div>

                    <img x-show="selected.gambar_url" :src="selected.gambar_url" :alt="'Dokumentasi pelatihan ' + selected.judul" class="mt-gutter-lg w-full h-44 sm:h-52 rounded-md object-cover border border-light-outline-variant">

                    <div class="mt-gutter-lg grid grid-cols-1 sm:grid-cols-2 gap-gutter-md rounded-md bg-light-surface-container border border-light-outline-variant p-gutter-lg">
                        <p class="font-body text-body-sm text-light-on-surface">
                            <strong class="font-label block text-light-on-surface-variant">Kapal Latih</strong>
                            <span x-text="selected.kapal_latih"></span>
                        </p>
                        <p class="font-body text-body-sm text-light-on-surface">
                            <strong class="font-label block text-light-on-surface-variant">Status Pelaksanaan</strong>
                            <span :class="statusBadgeClass(selected.status)" class="inline-flex items-center rounded-full px-gutter-md py-gutter-xs font-label text-label-md mt-1" x-text="selected.status"></span>
                        </p>
                        <p class="font-body text-body-sm text-light-on-surface">
                            <strong class="font-label block text-light-on-surface-variant">Tanggal Berangkat &amp; Kembali</strong>
                            <span x-text="selected.rentang_tanggal" class="tabular-nums"></span>
                        </p>
                        <p class="font-body text-body-sm text-light-on-surface">
                            <strong class="font-label block text-light-on-surface-variant">Lokasi / Rute</strong>
                            <span x-text="selected.lokasi"></span>
                        </p>
                        <p class="font-body text-body-sm text-light-on-surface">
                            <strong class="font-label block text-light-on-surface-variant">Kuota Peserta</strong>
                            <span class="tabular-nums" x-text="selected.peserta_terdaftar + ' / ' + selected.kuota_maksimal + ' Taruna'"></span>
                        </p>
                        <p class="font-body text-body-sm text-light-on-surface">
                            <strong class="font-label block text-light-on-surface-variant">Sisa Kuota</strong>
                            <span class="tabular-nums" x-text="sisaLabel(selected)"></span>
                        </p>
                        <p class="font-body text-body-sm text-light-on-surface sm:col-span-2" x-show="selected.instruktur">
                            <strong class="font-label block text-light-on-surface-variant">Instruktur / Perwira Pembimbing</strong>
                            <span x-text="selected.instruktur"></span>
                        </p>
                        <p class="font-body text-body-sm text-light-on-surface">
                            <strong class="font-label block text-light-on-surface-variant">Kode Jadwal</strong>
                            <span x-text="selected.kode_jadwal" class="tabular-nums"></span>
                        </p>
                    </div>

                    <p x-text="selected.deskripsi" class="font-body text-body-sm text-light-on-surface-variant mt-gutter-lg text-pretty"></p>

                    <div class="mt-gutter-lg pt-gutter-md border-t border-light-outline-variant flex justify-end">
                        <button type="button" @click="closeDetail()" class="rounded-md bg-warm-gold px-gutter-lg py-gutter-sm font-label text-label-lg text-deep-navy hover:bg-light-primary hover:text-pure-white transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-warm-gold">Tutup Detail</button>
                    </div>
                </div>
            </template>
        </div>
    </div>
@endsection
