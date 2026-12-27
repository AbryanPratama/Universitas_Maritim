<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Panel Admin Universitas Maritim — pengelolaan Pelatihan Bahari & Jadwal Kapal Latih.">
    <title>@yield('title', 'Panel Admin — Universitas Maritim')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="bg-light-surface-container text-light-on-surface font-body antialiased min-h-screen flex flex-col overflow-x-hidden">

    <!-- Header Panel Admin -->
    <header class="bg-deep-navy text-pure-white border-b-2 border-warm-gold sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-gutter-xl py-gutter-md flex flex-wrap items-center justify-between gap-gutter-md">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-gutter-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-warm-gold rounded-sm min-w-0">
                <div class="w-10 h-10 rounded-md bg-navy-muted flex items-center justify-center text-warm-gold shrink-0">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="5" r="2.5"></circle>
                        <line x1="12" y1="7.5" x2="12" y2="21"></line>
                        <path d="M5 12H2a10 10 0 0 0 20 0h-3"></path>
                        <line x1="8" y1="10" x2="16" y2="10"></line>
                    </svg>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="font-headline text-title-lg text-pure-white leading-tight truncate">Universitas Maritim</span>
                    <span class="font-label text-label-sm text-warm-gold">Panel Admin • Pelatihan Bahari</span>
                </div>
            </a>

            <nav aria-label="Navigasi panel admin" class="flex flex-wrap items-center gap-gutter-sm">
                <a href="{{ route('admin.dashboard') }}" @class([
                    'inline-flex items-center gap-gutter-xs rounded-sm px-gutter-md py-2 font-label text-label-md transition-colors duration-state-change',
                    'bg-warm-gold text-deep-navy' => request()->routeIs('admin.dashboard'),
                    'text-pure-white/85 hover:bg-navy-muted hover:text-pure-white' => ! request()->routeIs('admin.dashboard'),
                ])>
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">dashboard</span>
                    <span>Dashboard</span>
                </a>
                <a href="{{ route('admin.courses.index') }}" @class([
                    'inline-flex items-center gap-gutter-xs rounded-sm px-gutter-md py-2 font-label text-label-md transition-colors duration-state-change',
                    'bg-warm-gold text-deep-navy' => request()->routeIs('admin.courses.*'),
                    'text-pure-white/85 hover:bg-navy-muted hover:text-pure-white' => ! request()->routeIs('admin.courses.*'),
                ])>
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">directions_boat</span>
                    <span>Kelola Jadwal</span>
                </a>
                <a href="{{ route('beranda') }}" class="inline-flex items-center gap-gutter-xs rounded-sm px-gutter-md py-2 font-label text-label-md text-pure-white/85 hover:bg-navy-muted hover:text-pure-white transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">public</span>
                    <span>Lihat Portal</span>
                </a>
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-gutter-xs rounded-sm border border-pure-white/25 px-gutter-md py-2 font-label text-label-md text-pure-white hover:bg-navy-muted transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-warm-gold">
                        <span class="material-symbols-outlined text-body-md" aria-hidden="true">logout</span>
                        <span>Keluar</span>
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-gutter-xl py-gutter-xl sm:py-gutter-xl">
            @include('partials.flash-message')
            @yield('content')
        </div>
    </main>

    <footer class="bg-deep-navy text-pure-white/75 py-gutter-lg border-t border-navy-muted">
        <div class="max-w-7xl mx-auto px-4 sm:px-gutter-xl flex flex-col sm:flex-row items-center justify-between gap-gutter-sm">
            <p class="font-body text-body-sm">© 2027 Universitas Maritim — Panel Pengelolaan Pelatihan Bahari &amp; Jadwal Kapal Latih</p>
            <p class="font-label text-label-sm text-warm-gold">Deep Navy • Ocean Blue • Kuning Emas</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
