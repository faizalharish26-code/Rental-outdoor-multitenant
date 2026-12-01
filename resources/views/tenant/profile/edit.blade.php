<x-layouts::app :title="'Profil toko — ' . $tenant->name">
    <main class="mx-auto max-w-3xl space-y-6 p-4 sm:p-8">
        <header>
            <p class="text-sm font-semibold text-amber-800 dark:text-amber-300">
                {{ $tenant->name }}
            </p>
            <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight">
                Profil toko
            </h1>
            <p class="mt-2 text-zinc-600 dark:text-zinc-300">
                Perbarui informasi dasar, alamat, dan jam operasional toko outdoor milikmu.
            </p>
        </header>

        @if (session('success'))
            <div
                role="status"
                class="rounded-[4px] border border-emerald-300 bg-emerald-50 p-4 text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-100"
            >
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div
                role="alert"
                class="rounded-[4px] border border-red-300 bg-red-50 p-4 text-red-900 dark:border-red-800 dark:bg-red-950 dark:text-red-100"
            >
                Ada data yang perlu diperbaiki. Periksa pesan pada kolom form.
            </div>
        @endif

        <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm sm:p-6 dark:border-zinc-700 dark:bg-zinc-950">
            @php
                $storeCatalogUrl = route('customer.catalog.index', $tenant);
            @endphp
            <div class="flex flex-wrap items-start justify-between gap-2">
                <div>
                    <h2 class="text-sm font-semibold text-[#1C1B18] dark:text-white">Tautan katalog toko publik</h2>
                    <p class="mt-0.5 text-xs text-[#66625A] dark:text-zinc-400">
                        Bagikan tautan ini ke Instagram bio, WhatsApp, atau calon penyewa agar langsung masuk ke katalog toko Anda.
                    </p>
                </div>
            </div>

            <div class="mt-3 flex flex-col gap-2.5 sm:flex-row sm:items-center">
                <input
                    id="store_catalog_url"
                    type="text"
                    readonly
                    value="{{ $storeCatalogUrl }}"
                    class="block min-h-10 w-full flex-1 rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3 py-2 font-mono text-xs text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none dark:border-zinc-700 dark:bg-zinc-900 dark:text-zinc-200"
                >
                <div class="flex shrink-0 items-center gap-2">
                    <button
                        type="button"
                        id="copy_store_url_btn"
                        data-url="{{ $storeCatalogUrl }}"
                        class="inline-flex min-h-10 cursor-pointer items-center gap-1.5 rounded-[4px] bg-[#2B3E2F] px-3.5 py-2 text-xs font-semibold text-white transition-colors hover:bg-[#1F2E22]"
                    >
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect width="14" height="14" x="8" y="8" rx="2" ry="2"/>
                            <path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/>
                        </svg>
                        <span id="copy_store_url_label">Salin tautan</span>
                    </button>
                    <a
                        href="{{ $storeCatalogUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-10 items-center rounded-[4px] border border-[#D4CBBD] bg-white px-3.5 py-2 text-xs font-semibold text-[#1C1B18] hover:bg-[#F1ECE3] dark:border-zinc-700 dark:bg-zinc-900 dark:text-white"
                    >
                        Buka toko
                    </a>
                </div>
            </div>
        </section>

        <script>
            (function () {
                const btn = document.getElementById('copy_store_url_btn');
                const label = document.getElementById('copy_store_url_label');
                const input = document.getElementById('store_catalog_url');
                if (!btn || !label || !input) return;

                btn.addEventListener('click', async function () {
                    const url = btn.getAttribute('data-url') || input.value;
                    try {
                        if (navigator.clipboard && window.isSecureContext) {
                            await navigator.clipboard.writeText(url);
                        } else {
                            input.select();
                            document.execCommand('copy');
                        }
                        label.textContent = 'Tersalin!';
                        setTimeout(function () {
                            label.textContent = 'Salin tautan';
                        }, 2000);
                    } catch (e) {
                        input.select();
                    }
                });
            })();
        </script>

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ route('tenant.profile.update', $tenant) }}"
            class="space-y-6 rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm sm:p-6 dark:border-zinc-700 dark:bg-zinc-950"
        >
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium">Nama toko</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    required
                    value="{{ old('name', $tenant->name) }}"
                    class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                >
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium">Deskripsi toko</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                >{{ old('description', $tenant->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="address" class="block text-sm font-medium">Alamat lengkap</label>
                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    required
                    class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                >{{ old('address', $tenant->address) }}</textarea>
                @error('address')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <label for="google_maps_url" class="block text-sm font-medium">Link lokasi Google Maps</label>
                    @if ($tenant->googleMapsUrl())
                        <a
                            href="{{ $tenant->googleMapsUrl() }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1 text-xs font-semibold text-[#2B3E2F] underline hover:text-[#1F2E22]"
                        >
                            <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>
                            <span>Cek lokasi di Google Maps</span>
                        </a>
                    @endif
                </div>
                <input
                    id="google_maps_url"
                    name="google_maps_url"
                    type="url"
                    placeholder="https://maps.app.goo.gl/... atau https://www.google.com/maps/..."
                    value="{{ old('google_maps_url', $tenant->customGoogleMapsUrl()) }}"
                    class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                >
                <p class="mt-1 text-xs text-[#66625A]">
                    Opsional. Jika dikosongkan, tombol Google Maps di katalog toko otomatis mengarahkan berdasarkan nama &amp; alamat toko.
                </p>
                @error('google_maps_url')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="opening_hours" class="block text-sm font-medium">Jam buka</label>
                    <input
                        id="opening_hours"
                        name="opening_hours"
                        type="text"
                        placeholder="08:00"
                        value="{{ old('opening_hours', $tenant->operational_hours['open'] ?? '') }}"
                        class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                    >
                    @error('opening_hours')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="closing_hours" class="block text-sm font-medium">Jam tutup</label>
                    <input
                        id="closing_hours"
                        name="closing_hours"
                        type="text"
                        placeholder="21:00"
                        value="{{ old('closing_hours', $tenant->operational_hours['close'] ?? '') }}"
                        class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                    >
                    @error('closing_hours')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="logo" class="block text-sm font-medium">Logo toko (JPG/PNG/WEBP, maks 2 MB)</label>
                    @if ($tenant->logoUrl())
                        <img
                            src="{{ $tenant->logoUrl() }}"
                            alt="Logo {{ $tenant->name }}"
                            class="mt-2 h-16 w-16 rounded-[4px] border border-[#E4DDD2] object-cover"
                        >
                    @endif
                    <input
                        id="logo"
                        name="logo"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="mt-2 block w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-[#2B3E2F] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white"
                    >
                    @error('logo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="banner" class="block text-sm font-medium">Banner toko (JPG/PNG/WEBP, maks 2 MB)</label>
                    @if ($tenant->bannerUrl())
                        <img
                            src="{{ $tenant->bannerUrl() }}"
                            alt="Banner {{ $tenant->name }}"
                            class="mt-2 h-16 w-full rounded-[4px] border border-[#E4DDD2] object-cover"
                        >
                    @endif
                    <input
                        id="banner"
                        name="banner"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="mt-2 block w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-[#2B3E2F] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white"
                    >
                    @error('banner')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a
                    href="{{ route('tenant.dashboard', $tenant) }}"
                    class="rounded-[4px] bg-[#F1ECE3] px-4 py-2 text-sm font-semibold text-[#2B3E2F] hover:bg-[#E4DDD2]"
                >
                    Kembali
                </a>
                <button
                    type="submit"
                    class="rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-sm font-semibold text-white hover:bg-[#1F2E22]"
                >
                    Simpan perubahan
                </button>
            </div>
        </form>
    </main>
</x-layouts::app>
