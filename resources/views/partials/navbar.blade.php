<!-- 2. Sticky Navbar -->
@php
    $active = request()->routeIs('pelatihan-bahari') ? 'pelatihan-bahari' : 'beranda';
@endphp
<header x-data="{ open: false }" class="sticky top-0 z-40 bg-light-surface border-b-2 border-warm-gold shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-gutter-xl h-20 flex items-center justify-between gap-4">
        <a href="{{ route('beranda') }}" class="flex items-center gap-gutter-md shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ocean-blue rounded-sm min-w-0">
            <div class="w-11 h-11 rounded-md bg-deep-navy flex items-center justify-center text-warm-gold shrink-0">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="5" r="2.5"></circle>
                    <line x1="12" y1="7.5" x2="12" y2="21"></line>
                    <path d="M5 12H2a10 10 0 0 0 20 0h-3"></path>
                    <line x1="8" y1="10" x2="16" y2="10"></line>
                </svg>
            </div>
            <div class="flex flex-col min-w-0">
                <span class="font-headline text-title-lg text-light-on-surface leading-tight truncate">Universitas Maritim</span>
                <span class="font-label text-label-md text-light-on-surface-variant hidden sm:block">Unggul • Disiplin • Bahari</span>
            </div>
        </a>

        <nav aria-label="Navigasi utama" class="hidden lg:flex items-center gap-gutter-lg">
            <a href="{{ route('beranda') }}" @class([
                'font-label text-label-lg py-1',
                'text-light-secondary border-b-2 border-light-secondary' => $active === 'beranda',
                'text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change' => $active !== 'beranda',
            ])>Beranda</a>
            <a href="{{ route('beranda') }}#profil" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change py-1">Profil</a>
            <a href="{{ route('beranda') }}#program-studi" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change py-1">Program Studi</a>
            <a href="{{ route('beranda') }}#fasilitas" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change py-1">Fasilitas</a>
            <a href="{{ route('beranda') }}#berita" class="font-label text-label-lg text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change py-1">Berita &amp; Pengumuman</a>
            <a href="{{ route('pelatihan-bahari') }}" @class([
                'font-label text-label-lg py-1',
                'text-light-secondary border-b-2 border-light-secondary' => $active === 'pelatihan-bahari',
                'text-light-on-surface-variant hover:text-light-on-surface transition-colors duration-state-change' => $active !== 'pelatihan-bahari',
            ])>Pelatihan Bahari</a>
        </nav>

        <div class="flex items-center gap-2">
            <a href="{{ route('pelatihan-bahari') }}#daftar-jadwal" class="hidden sm:inline-flex items-center justify-center gap-gutter-sm rounded-md bg-warm-gold px-gutter-lg py-3 font-label text-label-lg text-deep-navy shadow-sm transition-colors duration-state-change hover:bg-light-primary hover:text-pure-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-warm-gold focus-visible:ring-offset-2 shrink-0">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">directions_boat</span>
                <span>Jadwal Kapal Latih</span>
            </a>
            <button type="button" @click="open = !open" class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-sm border border-light-outline-variant bg-light-surface text-light-on-surface hover:bg-light-surface-container transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ocean-blue" :aria-expanded="open.toString()" aria-label="Buka menu navigasi" aria-controls="mobile-menu">
                <span class="material-symbols-outlined text-headline-sm" x-text="open ? 'close' : 'menu'" aria-hidden="true">menu</span>
            </button>
        </div>
    </div>

    <!-- Menu navigasi mobile -->
    <div id="mobile-menu" x-show="open" x-cloak class="lg:hidden border-t border-light-outline-variant bg-light-surface">
        <nav aria-label="Navigasi utama mobile" class="max-w-7xl mx-auto px-4 py-4 flex flex-col gap-1">
            <a href="{{ route('beranda') }}" @click="open = false" @class([
                'font-label text-label-lg rounded-sm px-3 py-3',
                'text-light-secondary bg-light-secondary-container' => $active === 'beranda',
                'text-light-on-surface hover:bg-light-surface-container' => $active !== 'beranda',
            ])>Beranda</a>
            <a href="{{ route('beranda') }}#profil" @click="open = false" class="font-label text-label-lg text-light-on-surface hover:bg-light-surface-container rounded-sm px-3 py-3">Profil</a>
            <a href="{{ route('beranda') }}#program-studi" @click="open = false" class="font-label text-label-lg text-light-on-surface hover:bg-light-surface-container rounded-sm px-3 py-3">Program Studi</a>
            <a href="{{ route('beranda') }}#fasilitas" @click="open = false" class="font-label text-label-lg text-light-on-surface hover:bg-light-surface-container rounded-sm px-3 py-3">Fasilitas</a>
            <a href="{{ route('beranda') }}#berita" @click="open = false" class="font-label text-label-lg text-light-on-surface hover:bg-light-surface-container rounded-sm px-3 py-3">Berita &amp; Pengumuman</a>
            <a href="{{ route('pelatihan-bahari') }}" @click="open = false" @class([
                'font-label text-label-lg rounded-sm px-3 py-3',
                'text-light-secondary bg-light-secondary-container' => $active === 'pelatihan-bahari',
                'text-light-on-surface hover:bg-light-surface-container' => $active !== 'pelatihan-bahari',
            ])>Pelatihan Bahari &amp; Jadwal Kapal Latih</a>
            <a href="{{ route('pelatihan-bahari') }}#daftar-jadwal" @click="open = false" class="sm:hidden mt-2 inline-flex items-center justify-center gap-gutter-sm rounded-md bg-warm-gold px-gutter-lg py-3 font-label text-label-lg text-deep-navy shadow-sm">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true">directions_boat</span>
                <span>Jadwal Kapal Latih</span>
            </a>
        </nav>
    </div>
</header>
