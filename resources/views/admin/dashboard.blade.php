@extends('layouts.admin')

@section('title', 'Dashboard Admin — Universitas Maritim')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md mb-gutter-xl">
        <div>
            <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Ringkasan Operasional</span>
            <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface mt-gutter-xs">Dashboard Administrator</h1>
            <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-sm">Pantau jadwal pelatihan bahari, kapasitas kuota, dan sisa kursi kapal latih Universitas Maritim.</p>
        </div>
        <a href="{{ route('admin.courses.create') }}" class="inline-flex items-center justify-center gap-gutter-sm rounded-md bg-warm-gold px-gutter-lg py-3 font-label text-label-lg text-deep-navy shadow-sm hover:bg-deep-navy hover:text-pure-white transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-warm-gold shrink-0">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
            <span>Tambah Jadwal</span>
        </a>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-gutter-lg mb-gutter-xl">
        <div class="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm flex items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-md bg-light-secondary-container text-light-on-secondary-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">event_note</span>
            </div>
            <div>
                <p class="font-label text-label-md text-light-on-surface-variant uppercase tracking-wider">Jumlah Jadwal</p>
                <p class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ $statistik['total_jadwal'] }}</p>
            </div>
        </div>
        <div class="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm flex items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-md bg-light-primary-container text-light-on-primary-container flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">groups</span>
            </div>
            <div>
                <p class="font-label text-label-md text-light-on-surface-variant uppercase tracking-wider">Total Kuota</p>
                <p class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ number_format($statistik['total_kuota'], 0, ',', '.') }} <span class="font-body text-body-sm font-normal text-light-on-surface-variant">kursi</span></p>
            </div>
        </div>
        <div class="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm flex items-center gap-gutter-md">
            <div class="w-12 h-12 rounded-md bg-warm-gold text-deep-navy flex items-center justify-center shrink-0">
                <span class="material-symbols-outlined text-headline-md" aria-hidden="true">event_available</span>
            </div>
            <div>
                <p class="font-label text-label-md text-light-on-surface-variant uppercase tracking-wider">Sisa Kursi</p>
                <p class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ number_format($statistik['sisa_kursi'], 0, ',', '.') }} <span class="font-body text-body-sm font-normal text-light-on-surface-variant">kursi</span></p>
            </div>
        </div>
    </div>

    <!-- Status & Peserta -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg mb-gutter-xl">
        <div class="lg:col-span-5 rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm">
            <h2 class="font-title text-title-lg text-light-on-surface">Ringkasan Status</h2>
            <div class="mt-gutter-md grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-1 gap-gutter-sm">
                <div class="flex items-center justify-between gap-gutter-sm rounded-sm bg-light-secondary-container px-gutter-md py-gutter-sm">
                    <span class="font-label text-label-md text-light-on-secondary-container">Terjadwal</span>
                    <span class="font-headline text-title-lg text-light-on-secondary-container tabular-nums">{{ $statistik['terjadwal'] }}</span>
                </div>
                <div class="flex items-center justify-between gap-gutter-sm rounded-sm bg-success-tint px-gutter-md py-gutter-sm">
                    <span class="font-label text-label-md text-success">Berlangsung</span>
                    <span class="font-headline text-title-lg text-success tabular-nums">{{ $statistik['berlangsung'] }}</span>
                </div>
                <div class="flex items-center justify-between gap-gutter-sm rounded-sm bg-light-surface-container-high px-gutter-md py-gutter-sm">
                    <span class="font-label text-label-md text-light-on-surface-variant">Selesai</span>
                    <span class="font-headline text-title-lg text-light-on-surface-variant tabular-nums">{{ $statistik['selesai'] }}</span>
                </div>
            </div>
            <div class="mt-gutter-md pt-gutter-md border-t border-light-outline-variant flex items-center justify-between">
                <span class="font-body text-body-sm text-light-on-surface-variant">Total peserta terdaftar</span>
                <span class="font-title text-title-md text-light-on-surface tabular-nums">{{ number_format($statistik['total_peserta'], 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="lg:col-span-7 rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                <h2 class="font-title text-title-lg text-light-on-surface">Jadwal Aktif &amp; Mendatang</h2>
                <a href="{{ route('admin.courses.index') }}" class="font-label text-label-md text-light-secondary hover:text-deep-navy inline-flex items-center gap-gutter-xs">
                    <span>Lihat Semua</span>
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_forward</span>
                </a>
            </div>
            <div class="mt-gutter-md divide-y divide-light-outline-variant">
                @forelse ($jadwalTerdekat as $course)
                    <div class="py-gutter-md flex flex-wrap items-center justify-between gap-gutter-sm first:pt-0 last:pb-0">
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('admin.courses.show', $course) }}" class="font-title text-title-md text-light-on-surface hover:text-light-secondary break-words">{{ $course->judul }}</a>
                            <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $course->kode_jadwal }} • {{ $course->rentang_tanggal }}</p>
                        </div>
                        <span class="inline-flex items-center rounded-full px-gutter-md py-gutter-xs font-label text-label-sm {{ $course->status === 'Berlangsung' ? 'bg-success-tint text-success' : 'bg-light-secondary-container text-light-on-secondary-container' }}">{{ $course->status }}</span>
                    </div>
                @empty
                    <p class="font-body text-body-sm text-light-on-surface-variant py-gutter-md">Belum ada jadwal aktif atau mendatang.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
