@if (session('success'))
    <div role="alert" x-data="{ show: true }" x-show="show" x-cloak class="mb-gutter-lg flex items-start gap-gutter-md rounded-md border border-success/30 bg-success-tint p-gutter-md text-success">
        <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">check_circle</span>
        <p class="font-body text-body-sm flex-1">{{ session('success') }}</p>
        <button type="button" @click="show = false" aria-label="Tutup pesan" class="shrink-0 rounded-sm p-0.5 hover:bg-success/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-success">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">close</span>
        </button>
    </div>
@endif

@if (session('error'))
    <div role="alert" x-data="{ show: true }" x-show="show" x-cloak class="mb-gutter-lg flex items-start gap-gutter-md rounded-md border border-error/30 bg-error/10 p-gutter-md text-error">
        <span class="material-symbols-outlined text-title-lg shrink-0" aria-hidden="true">error</span>
        <p class="font-body text-body-sm flex-1">{{ session('error') }}</p>
        <button type="button" @click="show = false" aria-label="Tutup pesan" class="shrink-0 rounded-sm p-0.5 hover:bg-error/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-error">
            <span class="material-symbols-outlined text-body-md" aria-hidden="true">close</span>
        </button>
    </div>
@endif
