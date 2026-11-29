<x-customer title="Beranda — RentalOutdoor">
    <div class="mx-auto max-w-7xl space-y-12 px-4 py-8 sm:px-6 sm:py-12 lg:px-8">
        <!-- 1. HERO UTAMA -->
        <section class="relative overflow-hidden rounded-2xl bg-[#1F4D3A] p-7 shadow-md sm:p-10 lg:p-14">
            <div class="relative z-10 max-w-2xl">
                <div class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-[#E7EFE7]">
                    <span>Siap Naik Gunung &amp; Camping Tanpa Ribet</span>
                </div>

                <h1 class="mb-4 font-display text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                    Sewa Perlengkapan Outdoor dari Mitra Terdekat
                </h1>

                <p class="mb-8 max-w-xl text-sm leading-relaxed text-[#E7EFE7]/90 sm:text-base">
                    Temukan basecamp penyewaan tenda, carrier, sleeping bag, hingga perlengkapan masak gunung dalam satu platform multi-tenant dengan harga harian dan deposit yang transparan.
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    <a
                        href="{{ route('stores.index') }}"
                        class="inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3.5 text-sm font-semibold text-[#1F4D3A] shadow-sm transition-all hover:bg-[#E7EFE7]"
                    >
                        <span>Temukan Toko</span>
                    </a>

                    <a
                        href="{{ route('customer.catalog.all') }}"
                        class="inline-flex items-center gap-2 rounded-xl border border-white/20 bg-[#2D5C46] px-6 py-3.5 text-sm font-semibold text-white transition-all hover:bg-[#173b2c]"
                    >
                        <span>Jelajahi Katalog Alat &rarr;</span>
                    </a>
                </div>
            </div>

            <!-- Ilustrasi Gunung Geometris -->
            <div class="pointer-events-none absolute right-6 bottom-0 hidden select-none opacity-95 md:block lg:right-14" aria-hidden="true">
                <svg width="310" height="215" viewBox="0 0 310 215" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <polygon points="75,215 145,105 215,215" fill="#2D5C46" opacity="0.65" />
                    <polygon points="110,215 205,48 300,215" fill="#79967C" />
                    <polygon points="205,48 242,215 300,215" fill="#677F69" />
                </svg>
            </div>
        </section>

        <!-- 2. KATEGORI PERLENGKAPAN POPULER -->
        <section>
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="font-display text-xl font-bold text-[#1F4D3A] sm:text-2xl">Kategori Alat Populer</h2>
                    <p class="mt-0.5 text-sm text-[#58665E]">Cari perlengkapan sesuai kebutuhan perjalananmu</p>
                </div>
                <a href="{{ route('customer.catalog.all') }}" class="text-sm font-semibold text-[#1F4D3A] hover:underline">
                    Lihat semua &rarr;
                </a>
            </div>

            @php
                $categories = [
                    ['label' => 'Tenda Camping', 'query' => 'tenda', 'badge' => 'TD'],
                    ['label' => 'Carrier & Tas', 'query' => 'carrier', 'badge' => 'CR'],
                    ['label' => 'Sleeping Bag & Matras', 'query' => 'sleeping', 'badge' => 'SB'],
                    ['label' => 'Kompor & Cooking Set', 'query' => 'kompor', 'badge' => 'KM'],
                ];
            @endphp

            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                @foreach ($categories as $cat)
                    <a
                        href="{{ route('customer.catalog.all', ['q' => $cat['query']]) }}"
                        class="group flex items-center gap-4 rounded-2xl border border-[#DCE3DB] bg-white p-5 shadow-xs transition-all hover:border-[#1F4D3A] hover:bg-[#E7EFE7]/40"
                    >
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-[#E7EFE7] text-xs font-bold text-[#1F4D3A] transition-colors group-hover:bg-[#1F4D3A] group-hover:text-white">
                            {{ $cat['badge'] }}
                        </div>
                        <div>
                            <h3 class="font-display text-sm font-bold text-[#18231D] sm:text-base">{{ $cat['label'] }}</h3>
                            <span class="text-xs text-[#58665E]">Cek ketersediaan</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- 3. MITRA TOKO PILIHAN -->
        <section>
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="font-display text-xl font-bold text-[#1F4D3A] sm:text-2xl">Mitra Toko Outdoor Aktif</h2>
                    <p class="mt-0.5 text-sm text-[#58665E]">Pilih toko untuk melihat katalog lengkap dan stok alatnya</p>
                </div>
                <a href="{{ route('stores.index') }}" class="text-sm font-semibold text-[#1F4D3A] hover:underline">
                    Semua toko &rarr;
                </a>
            </div>

            @if (isset($featuredStores) && $featuredStores->isNotEmpty())
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach ($featuredStores as $store)
                        <article class="flex flex-col justify-between rounded-2xl border border-[#DCE3DB] bg-white p-5 shadow-xs transition-all hover:shadow-md">
                            <div>
                                @if ($store->bannerUrl())
                                    <img
                                        src="{{ $store->bannerUrl() }}"
                                        alt="Banner {{ $store->name }}"
                                        class="mb-4 h-36 w-full rounded-xl object-cover"
                                    >
                                @else
                                    <div class="mb-4 flex h-36 w-full items-end justify-center overflow-hidden rounded-xl bg-[#E7EFE7]">
                                        <svg class="mb-3 h-24 w-3/4" viewBox="0 0 240 120" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <polygon points="10,115 120,18 230,115" fill="#79967C" />
                                            <polygon points="86,115 120,52 154,115" fill="#1F4D3A" />
                                        </svg>
                                    </div>
                                @endif
                                <h3 class="mb-1 font-display text-lg font-bold text-[#18231D]">{{ $store->name }}</h3>
                                <p class="mb-4 text-xs text-[#58665E]">
                                    {{ $store->products_count ?? 0 }} alat tersedia di katalog · {{ $store->address }}
                                </p>
                            </div>

                            <a
                                href="{{ route('customer.catalog.index', ['tenant' => $store->slug]) }}"
                                class="w-full rounded-xl bg-[#1F4D3A] px-4 py-2.5 text-center text-sm font-semibold text-white transition-colors hover:bg-[#173b2c]"
                            >
                                Lihat Katalog Toko
                            </a>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-[#DCE3DB] bg-white p-8 text-center text-sm text-[#58665E]">
                    Belum ada mitra toko aktif yang ditampilkan.
                </div>
            @endif
        </section>

        <!-- 4. ALUR CARA SEWA -->
        <section id="cara-sewa" class="rounded-2xl border border-[#DCE3DB] bg-white p-6 shadow-xs sm:p-10">
            <div class="mb-8 max-w-xl">
                <h2 class="font-display text-xl font-bold text-[#1F4D3A] sm:text-2xl">Cara Sewa di RentalOutdoor</h2>
                <p class="mt-1 text-sm text-[#58665E]">Langkah singkat mulai dari memilih toko sampai perlengkapan siap dipakai.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                <div class="rounded-2xl bg-[#F5F1E8] p-5">
                    <span class="mb-3 flex h-8 w-8 items-center justify-center rounded-xl bg-[#1F4D3A] text-sm font-bold text-white">1</span>
                    <h3 class="mb-1 font-display text-base font-bold text-[#18231D]">Pilih Toko atau Alat</h3>
                    <p class="text-xs text-[#58665E] sm:text-sm">Cari mitra toko terdekat atau jelajahi katalog alat dari berbagai toko.</p>
                </div>
                <div class="rounded-2xl bg-[#F5F1E8] p-5">
                    <span class="mb-3 flex h-8 w-8 items-center justify-center rounded-xl bg-[#1F4D3A] text-sm font-bold text-white">2</span>
                    <h3 class="mb-1 font-display text-base font-bold text-[#18231D]">Atur Jadwal &amp; Pesanan</h3>
                    <p class="text-xs text-[#58665E] sm:text-sm">Tentukan alat dan tanggal penyewaan sesuai rencana pendakian atau camping kamu.</p>
                </div>
                <div class="rounded-2xl bg-[#F5F1E8] p-5">
                    <span class="mb-3 flex h-8 w-8 items-center justify-center rounded-xl bg-[#1F4D3A] text-sm font-bold text-white">3</span>
                    <h3 class="mb-1 font-display text-base font-bold text-[#18231D]">Ambil &amp; Mulai Petualangan</h3>
                    <p class="text-xs text-[#58665E] sm:text-sm">Lakukan pembayaran DP lalu ambil perlengkapan fisik di toko mitra pilihanmu.</p>
                </div>
            </div>
        </section>
    </div>
</x-customer>
