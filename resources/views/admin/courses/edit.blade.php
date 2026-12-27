@extends('layouts.admin')

@section('title', 'Ubah Jadwal Kapal Latih — Panel Admin')

@section('content')
    <div class="mb-gutter-xl">
        <nav aria-label="Breadcrumb" class="flex items-center gap-gutter-sm mb-gutter-md flex-wrap font-label text-label-md">
            <a href="{{ route('admin.dashboard') }}" class="text-light-on-surface-variant hover:text-light-secondary">Dashboard</a>
            <span class="material-symbols-outlined text-body-sm text-light-on-surface-variant" aria-hidden="true">chevron_right</span>
            <a href="{{ route('admin.courses.index') }}" class="text-light-on-surface-variant hover:text-light-secondary">Kelola Jadwal</a>
            <span class="material-symbols-outlined text-body-sm text-light-on-surface-variant" aria-hidden="true">chevron_right</span>
            <span class="text-light-secondary" aria-current="page">Ubah Jadwal</span>
        </nav>
        <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface">Ubah Jadwal Kapal Latih</h1>
        <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-sm tabular-nums">{{ $course->kode_jadwal }} — {{ $course->judul }}</p>
    </div>

    @include('admin.courses._form')
@endsection
