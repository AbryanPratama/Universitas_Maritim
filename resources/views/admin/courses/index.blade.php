@extends('layouts.admin')

@section('title', 'Kelola Jadwal Kapal Latih — Panel Admin')

@section('content')
    <div x-data="{ courseToDelete: null }">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-gutter-md mb-gutter-xl">
            <div>
                <span class="font-label text-label-md text-light-secondary uppercase tracking-wider">Modul Khusus • maritime_courses</span>
                <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface mt-gutter-xs">Kelola Jadwal Kapal Latih</h1>
                <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-sm">Tambah, lihat, ubah, atau hapus data pelatihan bahari dan jadwal operasional kapal latih.</p>
            </div>
            <a href="{{ route('admin.courses.create') }}" class="inline-flex items-center justify-center gap-gutter-sm rounded-md bg-warm-gold px-gutter-lg py-3 font-label text-label-lg text-deep-navy shadow-sm hover:bg-deep-navy hover:text-pure-white transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-warm-gold shrink-0">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">add</span>
                <span>Tambah Jadwal</span>
            </a>
        </div>

        <!-- Pencarian & Filter -->
        <form action="{{ route('admin.courses.index') }}" method="GET" class="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm mb-gutter-lg">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-md items-end">
                <div class="md:col-span-5">
                    <label for="admin-search" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Cari Jadwal</label>
                    <input id="admin-search" name="q" type="search" value="{{ request('q') }}" placeholder="Kode, judul, kapal latih, atau lokasi..." class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue">
                </div>
                <div class="md:col-span-3">
                    <label for="admin-kategori" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Kategori</label>
                    <select id="admin-kategori" name="kategori" class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue">
                        <option value="">Semua Kategori</option>
                        @foreach (\App\Models\MaritimeCourse::KATEGORI as $kategori)
                            <option value="{{ $kategori }}" @selected(request('kategori') === $kategori)>{{ $kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label for="admin-status" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Status</label>
                    <select id="admin-status" name="status" class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue">
                        <option value="">Semua Status</option>
                        @foreach (\App\Models\MaritimeCourse::STATUS as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 flex flex-wrap gap-gutter-sm">
                    <button type="submit" class="flex-1 inline-flex items-center justify-center gap-gutter-xs rounded-sm bg-deep-navy px-gutter-md py-2.5 font-label text-label-md text-pure-white hover:bg-navy-muted transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ocean-blue whitespace-nowrap">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">search</span>
                        <span>Cari</span>
                    </button>
                    <a href="{{ route('admin.courses.index') }}" class="inline-flex items-center justify-center rounded-sm border border-light-outline-variant bg-light-surface-container px-gutter-md py-2.5 font-label text-label-md text-light-on-surface hover:bg-light-surface-container-high transition-colors duration-state-change whitespace-nowrap" title="Reset filter">
                        <span class="material-symbols-outlined text-title-md" aria-hidden="true">restart_alt</span>
                    </a>
                </div>
            </div>
        </form>

        <!-- Tabel Desktop -->
        <div class="hidden md:block rounded-md border border-light-outline-variant bg-light-surface shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-light-surface-container border-b border-light-outline-variant">
                        <tr>
                            <th class="px-gutter-lg py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Kode &amp; Judul</th>
                            <th class="px-gutter-lg py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Kategori</th>
                            <th class="px-gutter-lg py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Status</th>
                            <th class="px-gutter-lg py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Tanggal</th>
                            <th class="px-gutter-lg py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase">Kuota</th>
                            <th class="px-gutter-lg py-gutter-md font-label text-label-md text-light-on-surface-variant uppercase text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-light-outline-variant">
                        @forelse ($courses as $course)
                            <tr class="hover:bg-light-surface-container transition-colors duration-state-change">
                                <td class="px-gutter-lg py-gutter-md max-w-xs">
                                    <p class="font-label text-label-sm text-light-secondary tabular-nums">{{ $course->kode_jadwal }}</p>
                                    <a href="{{ route('admin.courses.show', $course) }}" class="font-title text-title-md text-light-on-surface hover:text-light-secondary break-words">{{ $course->judul }}</a>
                                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $course->kapal_latih }}</p>
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-body text-body-sm text-light-on-surface-variant">{{ $course->kategori }}</td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <span class="inline-flex items-center rounded-full px-gutter-md py-gutter-xs font-label text-label-sm {{ $course->status === 'Berlangsung' ? 'bg-success-tint text-success' : ($course->status === 'Terjadwal' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-container-high text-light-on-surface-variant') }}">{{ $course->status }}</span>
                                </td>
                                <td class="px-gutter-lg py-gutter-md font-body text-body-sm text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $course->rentang_tanggal }}</td>
                                <td class="px-gutter-lg py-gutter-md font-body text-body-sm text-light-on-surface-variant tabular-nums whitespace-nowrap">{{ $course->peserta_terdaftar }} / {{ $course->kuota_maksimal }}<br><span class="font-label text-label-sm {{ $course->sisa_kursi > 0 ? 'text-light-tertiary' : 'text-error' }}">Sisa {{ $course->sisa_kursi }}</span></td>
                                <td class="px-gutter-lg py-gutter-md">
                                    <div class="flex items-center justify-end gap-gutter-sm">
                                        <a href="{{ route('admin.courses.show', $course) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-sm border border-light-outline-variant text-light-secondary hover:bg-light-secondary-container" title="Lihat detail" aria-label="Lihat detail {{ $course->judul }}">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">visibility</span>
                                        </a>
                                        <a href="{{ route('admin.courses.edit', $course) }}" class="inline-flex items-center justify-center w-9 h-9 rounded-sm border border-light-outline-variant text-light-secondary hover:bg-light-secondary-container" title="Ubah" aria-label="Ubah {{ $course->judul }}">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">edit</span>
                                        </a>
                                        <button type="button" @click="courseToDelete = @js($course->only('id', 'judul', 'kode_jadwal'))" class="inline-flex items-center justify-center w-9 h-9 rounded-sm border border-error/30 text-error hover:bg-error/10" title="Hapus" aria-label="Hapus {{ $course->judul }}">
                                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">delete</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-gutter-lg py-gutter-xl text-center">
                                    <p class="font-title text-title-md text-light-on-surface">Tidak ada jadwal ditemukan</p>
                                    <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">Ubah kata kunci pencarian atau tambahkan jadwal baru.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Kartu Mobile -->
        <div class="md:hidden flex flex-col gap-gutter-md">
            @forelse ($courses as $course)
                <article class="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg shadow-sm flex flex-col gap-gutter-sm">
                    <div class="flex flex-wrap items-center justify-between gap-gutter-sm">
                        <span class="font-label text-label-sm text-light-secondary tabular-nums">{{ $course->kode_jadwal }}</span>
                        <span class="inline-flex items-center rounded-full px-gutter-md py-gutter-xs font-label text-label-sm {{ $course->status === 'Berlangsung' ? 'bg-success-tint text-success' : ($course->status === 'Terjadwal' ? 'bg-light-secondary-container text-light-on-secondary-container' : 'bg-light-surface-container-high text-light-on-surface-variant') }}">{{ $course->status }}</span>
                    </div>
                    <a href="{{ route('admin.courses.show', $course) }}" class="font-title text-title-lg text-light-on-surface">{{ $course->judul }}</a>
                    <p class="font-body text-body-sm text-light-on-surface-variant">{{ $course->kategori }} • {{ $course->kapal_latih }}</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">{{ $course->rentang_tanggal }}</p>
                    <p class="font-body text-body-sm text-light-on-surface-variant tabular-nums">Kuota: {{ $course->peserta_terdaftar }} / {{ $course->kuota_maksimal }} (Sisa {{ $course->sisa_kursi }})</p>
                    <div class="pt-gutter-md mt-gutter-xs border-t border-light-outline-variant flex flex-wrap gap-gutter-sm">
                        <a href="{{ route('admin.courses.show', $course) }}" class="inline-flex items-center gap-gutter-xs rounded-sm border border-light-outline-variant px-gutter-md py-gutter-sm font-label text-label-md text-light-secondary">Lihat</a>
                        <a href="{{ route('admin.courses.edit', $course) }}" class="inline-flex items-center gap-gutter-xs rounded-sm border border-light-outline-variant px-gutter-md py-gutter-sm font-label text-label-md text-light-secondary">Ubah</a>
                        <button type="button" @click="courseToDelete = @js($course->only('id', 'judul', 'kode_jadwal'))" class="inline-flex items-center gap-gutter-xs rounded-sm border border-error/30 px-gutter-md py-gutter-sm font-label text-label-md text-error">Hapus</button>
                    </div>
                </article>
            @empty
                <div class="rounded-md border border-dashed border-light-outline bg-light-surface p-gutter-xl text-center">
                    <p class="font-title text-title-md text-light-on-surface">Tidak ada jadwal ditemukan</p>
                </div>
            @endforelse
        </div>

        @if ($courses->hasPages())
            <div class="mt-gutter-lg">{{ $courses->links() }}</div>
        @endif

        <!-- Modal Konfirmasi Hapus -->
        <div x-show="courseToDelete !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-deep-navy/70 p-gutter-md" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title" @keydown.escape.window="courseToDelete = null" @click.self="courseToDelete = null">
            <div x-show="courseToDelete !== null" class="w-full max-w-md rounded-lg bg-light-surface border border-light-outline-variant shadow-sm p-gutter-xl">
                <div class="w-12 h-12 rounded-full bg-error/10 text-error flex items-center justify-center">
                    <span class="material-symbols-outlined text-headline-md" aria-hidden="true">warning</span>
                </div>
                <h2 id="delete-modal-title" class="font-headline text-headline-sm text-light-on-surface mt-gutter-md">Konfirmasi Hapus Jadwal</h2>
                <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-sm">
                    Apakah Anda yakin ingin menghapus jadwal <strong class="text-light-on-surface" x-text="courseToDelete && courseToDelete.judul"></strong> (<span x-text="courseToDelete && courseToDelete.kode_jadwal"></span>)? Tindakan ini tidak dapat dibatalkan.
                </p>
                <div class="mt-gutter-lg flex flex-wrap justify-end gap-gutter-sm">
                    <button type="button" @click="courseToDelete = null" class="rounded-md border border-light-outline-variant bg-light-surface px-gutter-lg py-gutter-sm font-label text-label-md text-light-on-surface hover:bg-light-surface-container transition-colors duration-state-change">Batal</button>
                    <form :action="courseToDelete ? '{{ route('admin.courses.index') }}/' + courseToDelete.id : '#'" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-md bg-error px-gutter-lg py-gutter-sm font-label text-label-md text-on-error hover:opacity-90 transition-opacity duration-state-change inline-flex items-center gap-gutter-xs">
                            <span class="material-symbols-outlined text-body-md" aria-hidden="true">delete</span>
                            <span>Ya, Hapus</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
