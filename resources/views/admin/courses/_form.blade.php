@php
    $isEdit = $course->exists;
    $value = fn (string $field, mixed $default = '') => old($field, $course->{$field} ?? $default);
    $tanggalMulai = old('tanggal_mulai', $course->tanggal_mulai ? $course->tanggal_mulai->format('Y-m-d') : '');
    $tanggalSelesai = old('tanggal_selesai', $course->tanggal_selesai ? $course->tanggal_selesai->format('Y-m-d') : '');
@endphp

<form action="{{ $isEdit ? route('admin.courses.update', $course) : route('admin.courses.store') }}" method="POST" enctype="multipart/form-data" x-data="{ preview: null }" class="rounded-md border border-light-outline-variant bg-light-surface p-gutter-lg sm:p-gutter-xl shadow-sm" novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-gutter-lg">
        <div>
            <label for="kode_jadwal" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Kode Jadwal <span class="text-error">*</span></label>
            <input id="kode_jadwal" name="kode_jadwal" type="text" value="{{ $value('kode_jadwal') }}" placeholder="Contoh: PLB-2027-03G" required class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue @error('kode_jadwal') border-error @enderror">
            @error('kode_jadwal')
                <p class="mt-gutter-xs font-body text-body-sm text-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="kategori" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Kategori Pelatihan <span class="text-error">*</span></label>
            <select id="kategori" name="kategori" required class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue @error('kategori') border-error @enderror">
                @foreach (\App\Models\MaritimeCourse::KATEGORI as $kategori)
                    <option value="{{ $kategori }}" @selected($value('kategori') === $kategori)>{{ $kategori }}</option>
                @endforeach
            </select>
            @error('kategori')
                <p class="mt-gutter-xs font-body text-body-sm text-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="judul" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Judul Pelatihan / Kegiatan <span class="text-error">*</span></label>
            <input id="judul" name="judul" type="text" value="{{ $value('judul') }}" placeholder="Contoh: Pelayaran Navigasi Pesisir & Radar" required class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue @error('judul') border-error @enderror">
            @error('judul')
                <p class="mt-gutter-xs font-body text-body-sm text-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="status" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Status Pelaksanaan <span class="text-error">*</span></label>
            <select id="status" name="status" required class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue @error('status') border-error @enderror">
                @foreach (\App\Models\MaritimeCourse::STATUS as $status)
                    <option value="{{ $status }}" @selected($value('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
            @error('status')
                <p class="mt-gutter-xs font-body text-body-sm text-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="kapal_latih" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Nama Kapal Latih <span class="text-error">*</span></label>
            <input id="kapal_latih" name="kapal_latih" type="text" value="{{ $value('kapal_latih') }}" placeholder="Contoh: KM Latih Nusantara 01" required class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue @error('kapal_latih') border-error @enderror">
            @error('kapal_latih')
                <p class="mt-gutter-xs font-body text-body-sm text-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="tanggal_mulai" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Tanggal Mulai <span class="text-error">*</span></label>
            <input id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ $tanggalMulai }}" required class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue @error('tanggal_mulai') border-error @enderror">
            @error('tanggal_mulai')
                <p class="mt-gutter-xs font-body text-body-sm text-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="tanggal_selesai" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Tanggal Selesai <span class="text-error">*</span></label>
            <input id="tanggal_selesai" name="tanggal_selesai" type="date" value="{{ $tanggalSelesai }}" required class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue @error('tanggal_selesai') border-error @enderror">
            @error('tanggal_selesai')
                <p class="mt-gutter-xs font-body text-body-sm text-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="lokasi" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Lokasi / Rute Pelayaran <span class="text-error">*</span></label>
            <input id="lokasi" name="lokasi" type="text" value="{{ $value('lokasi') }}" placeholder="Contoh: Tanjung Priok – Selat Sunda" required class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue @error('lokasi') border-error @enderror">
            @error('lokasi')
                <p class="mt-gutter-xs font-body text-body-sm text-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="instruktur" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Instruktur / Perwira Pembimbing</label>
            <input id="instruktur" name="instruktur" type="text" value="{{ $value('instruktur') }}" placeholder="Contoh: Capt. Hendra Kusuma, M.Mar." class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue @error('instruktur') border-error @enderror">
            @error('instruktur')
                <p class="mt-gutter-xs font-body text-body-sm text-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-2 gap-gutter-md">
            <div>
                <label for="kuota_maksimal" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Kuota Maksimal <span class="text-error">*</span></label>
                <input id="kuota_maksimal" name="kuota_maksimal" type="number" min="1" max="1000" value="{{ $value('kuota_maksimal') }}" required class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface tabular-nums focus:border-ocean-blue focus:ring-ocean-blue @error('kuota_maksimal') border-error @enderror">
                @error('kuota_maksimal')
                    <p class="mt-gutter-xs font-body text-body-sm text-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="peserta_terdaftar" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Peserta Terdaftar <span class="text-error">*</span></label>
                <input id="peserta_terdaftar" name="peserta_terdaftar" type="number" min="0" value="{{ $value('peserta_terdaftar') }}" required class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface tabular-nums focus:border-ocean-blue focus:ring-ocean-blue @error('peserta_terdaftar') border-error @enderror">
                @error('peserta_terdaftar')
                    <p class="mt-gutter-xs font-body text-body-sm text-error" role="alert">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="md:col-span-2">
            <label for="deskripsi" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Deskripsi Pelatihan <span class="text-error">*</span></label>
            <textarea id="deskripsi" name="deskripsi" rows="4" placeholder="Jelaskan materi, tujuan, dan persyaratan pelatihan..." required class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface focus:border-ocean-blue focus:ring-ocean-blue @error('deskripsi') border-error @enderror">{{ $value('deskripsi') }}</textarea>
            @error('deskripsi')
                <p class="mt-gutter-xs font-body text-body-sm text-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2">
            <label for="gambar" class="block font-label text-label-md text-light-on-surface mb-gutter-xs">Gambar Pelatihan (Opsional)</label>
            <input id="gambar" name="gambar" type="file" accept="image/jpeg,image/png,image/webp" @change="preview = $event.target.files && $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null" class="w-full rounded-sm border border-light-outline-variant bg-light-surface px-gutter-md py-2.5 font-body text-body-sm text-light-on-surface file:mr-gutter-md file:rounded-sm file:border-0 file:bg-deep-navy file:px-gutter-md file:py-gutter-sm file:font-label file:text-label-md file:text-pure-white hover:file:bg-navy-muted focus:border-ocean-blue focus:ring-ocean-blue @error('gambar') border-error @enderror">
            <p class="font-body text-body-sm text-light-on-surface-variant mt-gutter-xs">Format JPG, PNG, atau WEBP, maksimal 2 MB.</p>
            @error('gambar')
                <p class="mt-gutter-xs font-body text-body-sm text-error" role="alert">{{ $message }}</p>
            @enderror

            @if ($course->gambar)
                <div class="mt-gutter-md flex flex-wrap items-center gap-gutter-md">
                    <img x-show="!preview" src="{{ asset($course->gambar) }}" alt="Gambar jadwal saat ini" class="w-28 h-20 rounded-sm object-cover border border-light-outline-variant">
                    <img x-show="preview" :src="preview" x-cloak alt="Pratinjau gambar baru" class="w-28 h-20 rounded-sm object-cover border border-light-outline-variant">
                    <label class="inline-flex items-center gap-gutter-sm font-body text-body-sm text-error cursor-pointer">
                        <input type="checkbox" name="hapus_gambar" value="1" class="rounded-sm border-error text-error focus:ring-error">
                        <span>Hapus gambar saat ini</span>
                    </label>
                </div>
            @else
                <img x-show="preview" :src="preview" x-cloak alt="Pratinjau gambar baru" class="mt-gutter-md w-28 h-20 rounded-sm object-cover border border-light-outline-variant">
            @endif
        </div>
    </div>

    <div class="mt-gutter-xl pt-gutter-lg border-t border-light-outline-variant flex flex-wrap items-center justify-end gap-gutter-md">
        <a href="{{ $isEdit ? route('admin.courses.show', $course) : route('admin.courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-light-outline-variant bg-light-surface px-gutter-lg py-3 font-label text-label-md text-light-on-surface hover:bg-light-surface-container transition-colors duration-state-change">Batal</a>
        <button type="submit" class="inline-flex items-center justify-center gap-gutter-sm rounded-md bg-warm-gold px-gutter-lg py-3 font-label text-label-lg text-deep-navy shadow-sm hover:bg-deep-navy hover:text-pure-white transition-colors duration-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-warm-gold">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">save</span>
            <span>{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Jadwal' }}</span>
        </button>
    </div>
</form>
