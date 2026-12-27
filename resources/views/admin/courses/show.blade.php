@extends('layouts.admin')

@section('title', $course->judul.' — Panel Admin')

@section('content')
    <div x-data="{ confirmDelete: false }">
        <div class="mb-gutter-xl">
            <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm mb-gutter-md flex-wrap font-label text-label-md">
                <a href="{{ route('admin.dashboard') }}" class="text-light-on-surface-variant hover:text-light-secondary">Dashboard</a>
                <span class="material-symbols-outlined text-body-sm text-light-on-surface-variant" aria-hidden="true">chevron_right</span>
                <a href="{{ route('admin.courses.index') }}" class="text-light-on-surface-variant hover:text-light-secondary">Kelola Jadwal</a>
                <span class="material-symbols-outlined text-body-sm text-light-on-surface-variant" aria-hidden="true">chevron_right</span>
                <span class="text-light-secondary" aria-current="page">Detail Jadwal</span>
            </nav>

            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md">
                <div>
                    <div class="flex flex-wrap items-center gap-gutter-sm mb-gutter-sm">
                        <span class="inline-flex items-center rounded-full bg-light-surface-container-high px-gutter-md py-gutter-xs font-label text-label-sm text-light-on-surface-variant">{{ $course->kategori }}</span>
                        <span class="inline-flex items-center rounded-full px-gutter-md py-gutter-xs font-label text-label-sm {{ $course->status === 'Berlangsung' ? 'bg-success-tint text-success' : ($course->status === 'Terjadwal' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-container-high text-light-on-surface-variant') }}">{{ $course->status }}</span>
                    </div>
                    <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface text-balance">{{ $course->judul }}</h1>
                    <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-sm tabular-nums">Kode Jadwal: {{ $course->kode_jadwal }}</p>
                </div>
                <div class="flex flex-wrap gap-gutter-sm">
                    <a href="{{ route('admin.courses.edit', $course) }}" class="inline-flex items-center gap-gutter-xs rounded-md bg-warm-gold px-gutter-lg py-3 font-label text-label-md text-deep-navy shadow-sm hover:bg-deep-navy hover:text-pure-white transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                        <span>Ubah Jadwal</span>
                    </a>
                    <button type="button" @click="confirmDelete = true" class="inline-flex items-center gap-gutter-xs rounded-md border border-error/30 bg-light-surface px-gutter-lg py-3 font-label text-label-md text-error hover:bg-error/10 transition-colors duration-state-change">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                        <span>Hapus</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg">
            <div class="lg:col-span-8 rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm">
                <h2 class="font-title text-title-lg text-light-on-surface mb-gutter-lg">Informasi Pelatihan</h2>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-lg">
                    <div>
                        <dt class="font-label text-label-md text-light-on-surface-variant uppercase">Kapal Latih</dt>
                        <dd class="font-body text-body-md text-light-on-surface mt-gutter-xs">{{ $course->kapal_latih }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-label-md text-light-on-surface-variant uppercase">Instruktur / Perwira Pembimbing</dt>
                        <dd class="font-body text-body-md text-light-on-surface mt-gutter-xs">{{ $course->instruktur ?: '—' }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-label-md text-light-on-surface-variant uppercase">Tanggal Mulai</dt>
                        <dd class="font-body text-body-md text-light-on-surface mt-gutter-xs tabular-nums">{{ $course->tanggal_mulai_label }}</dd>
                    </div>
                    <div>
                        <dt class="font-label text-label-md text-light-on-surface-variant uppercase">Tanggal Selesai</dt>
                        <dd class="font-body text-body-md text-light-on-surface mt-gutter-xs tabular-nums">{{ $course->tanggal_selesai_label }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-label text-label-md text-light-on-surface-variant uppercase">Lokasi / Rute</dt>
                        <dd class="font-body text-body-md text-light-on-surface mt-gutter-xs">{{ $course->lokasi }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="font-label text-label-md text-light-on-surface-variant uppercase">Deskripsi</dt>
                        <dd class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs text-pretty">{{ $course->deskripsi }}</dd>
                    </div>
                </dl>
            </div>

            <div class="lg:col-span-4 flex flex-col gap-gutter-lg">
                <div class="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm">
                    <h2 class="font-title text-title-lg text-light-on-surface mb-gutter-md">Kapasitas Peserta</h2>
                    <div class="flex items-baseline gap-gutter-sm">
                        <span class="font-headline text-headline-md text-light-on-surface tabular-nums">{{ $course->peserta_terdaftar }}</span>
                        <span class="font-body text-body-sm text-light-on-surface-variant tabular-nums">/ {{ $course->kuota_maksimal }} peserta</span>
                    </div>
                    <div class="mt-gutter-md h-2 w-full rounded-full bg-light-surface-container-high overflow-hidden">
                        <div class="h-full rounded-full {{ $course->sisa_kursi > 0 ? 'bg-warm-gold' : 'bg-success' }}" style="width: {{ $course->persentase_terisi }}%"></div>
                    </div>
                    <div class="mt-gutter-sm flex items-center justify-between font-label text-label-md">
                        <span class="text-light-on-surface-variant tabular-nums">{{ $course->persentase_terisi }}% terisi</span>
                        <span class="{{ $course->sisa_kursi > 0 ? 'text-light-tertiary' : 'text-error' }} tabular-nums">{{ $course->sisa_kursi > 0 ? 'Sisa '.$course->sisa_kursi.' Kursi' : 'Kuota Penuh' }}</span>
                    </div>
                </div>

                <div class="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm">
                    <h2 class="font-title text-title-lg text-light-on-surface mb-gutter-md">Gambar Pelatihan</h2>
                    @if ($course->gambar)
                        <img src="{{ asset($course->gambar) }}" alt="Gambar {{ $course->judul }}" class="w-full h-44 object-cover rounded-sm border border-light-outline-variant">
                    @else
                        <div class="h-36 rounded-sm bg-light-surface-container border border-dashed border-light-outline flex items-center justify-center text-light-on-surface-variant">
                            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">image</span>
                        </div>
                    @endif
                    <a href="{{ route('pelatihan-bahari', ['kode' => $course->kode_jadwal]) }}" class="mt-gutter-md inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary hover:text-deep-navy">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">public</span>
                        <span>Lihat di Portal Publik</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Konfirmasi Hapus -->
        <div x-show="confirmDelete" x-cloak @keydown.escape.window="confirmDelete = false" class="fixed inset-0 z-50 flex items-center justify-center bg-deep-navy/70 p-gutter-md" role="dialog" aria-modal="true" aria-labelledby="delete-detail-title" @click.self="confirmDelete = false">
            <div class="w-full max-w-md rounded-lg bg-light-surface border border-light-outline-variant p-gutter-xl">
                <div class="w-12 h-12 rounded-full bg-error/10 text-error flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">warning</span>
                </div>
                <h2 id="delete-detail-title" class="font-headline text-headline-sm text-light-on-surface mt-gutter-md">Konfirmasi Hapus Jadwal</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-sm">Apakah Anda yakin ingin menghapus jadwal <strong class="text-light-on-surface">{{ $course->judul }}</strong>? Tindakan ini tidak dapat dibatalkan.</p>
                <div class="mt-gutter-lg flex flex-wrap justify-end gap-gutter-sm">
                    <button type="button" @click="confirmDelete = false" class="rounded-md border border-light-outline-variant px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface hover:bg-light-surface-container">Batal</button>
                    <form action="{{ route('admin.courses.destroy', $course) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-md bg-error px-gutter-lg py-gutter-sm font-label text-label-md text-on-error hover:opacity-90">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
