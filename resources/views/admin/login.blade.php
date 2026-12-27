<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Admin — Universitas Maritim</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-deep-navy min-h-screen flex flex-col items-center justify-center p-gutter-md overflow-x-hidden">

    <div class="w-full max-w-md">
        <div class="flex flex-col items-center text-center mb-gutter-xl">
            <div class="w-14 h-14 rounded-md bg-navy-muted flex items-center justify-center text-warm-gold border border-warm-gold/40">
                <svg class="w-8 h-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="5" r="2.5"></circle>
                    <line x1="12" y1="7.5" x2="12" y2="21"></line>
                    <path d="M5 12H2a10 10 0 0 0 20 0h-3"></path>
                    <line x1="8" y1="10" x2="16" y2="10"></line>
                </svg>
            </div>
            <h1 class="font-headline text-headline-sm text-pure-white mt-gutter-md">Panel Admin Universitas Maritim</h1>
            <p class="font-body text-body-sm text-pure-white/75 mt-gutter-xs">Kelola Pelatihan Bahari &amp; Jadwal Kapal Latih</p>
        </div>

        <div class="rounded-lg bg-light-surface border-t-4 border-warm-gold shadow-sm p-gutter-xl">
            <h2 class="font-headline text-headline-sm text-light-on-surface">Masuk ke Akun Admin</h2>
            <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">Silakan masukkan email dan kata sandi administrator Anda.</p>

            @include('partials.flash-message')

            <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-gutter-lg flex flex-col gap-gutter-lg" novalidate>
                @csrf
                <div>
                    <label for="email" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Alamat Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="admin@maritim.ac.id" class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue @error('email') border-error @enderror">
                    @error('email')
                        <p class="mt-gutter-xs font-body text-body-sm text-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Kata Sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue @error('password') border-error @enderror">
                    @error('password')
                        <p class="mt-gutter-xs font-body text-body-sm text-error" role="alert">{{ $message }}</p>
                    @enderror
                </div>

                <label class="inline-flex items-center gap-gutter-sm font-body text-body-sm text-light-on-surface-variant cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded-sm border-light-outline-variant text-ocean-blue focus:ring-ocean-blue">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm rounded-md bg-warm-gold px-gutter-lg py-3 font-label text-label-lg text-deep-navy shadow-sm hover:bg-deep-navy hover:text-pure-white transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-warm-gold focus-visible:ring-offset-2">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                    <span>Masuk</span>
                </button>
            </form>

            <div class="mt-gutter-lg pt-gutter-md border-t border-light-outline-variant text-center">
                <a href="{{ route('beranda') }}" class="inline-flex items-center gap-gutter-xs font-label text-label-md text-light-secondary hover:text-deep-navy transition-colors duration-state-change">
                    <span class="material-symbols-outlined text-body-md" aria-hidden="true">arrow_back</span>
                    <span>Kembali ke Portal Publik</span>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
