<!-- 1. Top Utility Bar -->
<div class="bg-deep-navy text-pure-white border-b border-navy-muted">
    <div class="max-w-7xl mx-auto px-4 sm:px-gutter-xl min-h-10 py-2 sm:py-0 flex items-center justify-between gap-3">
        <div class="flex items-center gap-gutter-sm min-w-0">
            <span class="material-symbols-outlined text-body-md text-warm-gold shrink-0" aria-hidden="true">anchor</span>
            <span class="font-label text-label-md text-pure-white/90 leading-snug">Portal Resmi Pendidikan Tinggi Kemaritiman Indonesia</span>
        </div>
        <div class="hidden md:flex items-center gap-gutter-lg shrink-0">
            <nav aria-label="Tautan cepat portal akademik" class="flex items-center gap-gutter-lg">
                <a href="{{ route('beranda') }}#kontak" class="font-label text-label-md text-pure-white/90 hover:text-warm-gold transition-colors duration-state-change">SIAKAD</a>
                <a href="{{ route('beranda') }}#kontak" class="font-label text-label-md text-pure-white/90 hover:text-warm-gold transition-colors duration-state-change">E-Learning</a>
                <a href="{{ route('beranda') }}#kontak" class="font-label text-label-md text-pure-white/90 hover:text-warm-gold transition-colors duration-state-change">Perpustakaan</a>
            </nav>
            <div class="h-4 w-px bg-navy-muted" aria-hidden="true"></div>
            <div class="inline-flex items-center rounded-full bg-navy-muted p-0.5" role="group" aria-label="Pengubah bahasa">
                <button type="button" class="px-gutter-sm py-0.5 rounded-full bg-light-secondary text-pure-white font-label text-label-sm" aria-pressed="true">ID</button>
                <button type="button" class="px-gutter-sm py-0.5 rounded-full text-pure-white/80 hover:text-pure-white font-label text-label-sm" aria-pressed="false" title="Bahasa Inggris segera tersedia">EN</button>
            </div>
        </div>
    </div>
</div>
