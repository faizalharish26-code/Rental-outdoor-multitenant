<x-customer title="RentalOutdoor — Sewa Perlengkapan Gunung & Camping">
    {{-- 1. HERO EDITORIAL FIELD JOURNAL (Patagonia × Snow Peak × Hipcamp) --}}
    <section class="bg-[#FAF8F4] pt-10 pb-14 sm:pt-14 sm:pb-20">
        <div class="mx-auto max-w-[1360px] px-5 sm:px-8 lg:px-12">
            <div class="grid items-end gap-10 lg:grid-cols-12 lg:gap-12">
                {{-- Kiri: Judul Serif Tenang + Pencarian Natural --}}
                <div class="lg:col-span-5">
                    <h1 class="font-serif text-[40px] leading-[1.08] font-normal tracking-[-0.02em] text-[#1C1B18] sm:text-[52px]">
                        Pinjam perlengkapan yang <em class="italic">terawat</em>, langsung dari toko terdekat.
                    </h1>
                    <p class="mt-5 max-w-md text-[15px] leading-relaxed text-[#66625A]">
                        Tenda, carrier, sleeping bag, dan alat masak gunung dari toko outdoor lokal. Cek ketersediaan unit asli dan pesan sebelum berangkat.
                    </p>

                    <form
                        method="GET"
                        action="{{ route('customer.catalog.all') }}"
                        class="mt-8 flex items-center border-b border-[#1C1B18] pb-2"
                    >
                        <input
                            type="text"
                            name="q"
                            placeholder="Cari tenda 4 orang, carrier 60L, sleeping bag..."
                            aria-label="Cari perlengkapan outdoor"
                            class="w-full bg-transparent py-1.5 text-sm text-[#1C1B18] placeholder:text-[#9D968A] focus:outline-none"
                        >
                        <button
                            type="submit"
                            class="shrink-0 cursor-pointer pl-4 text-sm font-medium text-[#2B3E2F] transition-colors hover:text-[#1C1B18]"
                        >
                            Cari &rarr;
                        </button>
                    </form>

                    <div class="mt-6 flex flex-wrap gap-x-5 gap-y-2 text-[13px] text-[#66625A]">
                        <a href="{{ route('customer.catalog.all', ['q' => 'tenda']) }}" class="transition-colors hover:text-[#1C1B18]">Tenda</a>
                        <a href="{{ route('customer.catalog.all', ['q' => 'carrier']) }}" class="transition-colors hover:text-[#1C1B18]">Carrier</a>
                        <a href="{{ route('customer.catalog.all', ['q' => 'sleeping']) }}" class="transition-colors hover:text-[#1C1B18]">Sleeping Bag</a>
                        <a href="{{ route('customer.catalog.all', ['q' => 'kompor']) }}" class="transition-colors hover:text-[#1C1B18]">Kompor &amp; Masak</a>
                    </div>
                </div>

                {{-- Kanan: Foto Editorial Lebar Tanpa Teks di Atas Foto --}}
                <div class="lg:col-span-7">
                    <div class="aspect-[16/10] w-full overflow-hidden rounded-[4px] bg-[#F1ECE3]">
                        <img
                            src="https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1600&q=85"
                            alt="Perkemahan pagi di lereng pegunungan"
                            class="h-full w-full object-cover"
                        >
                    </div>
                    <p class="mt-2.5 text-right text-xs text-[#66625A]">
                        Perlengkapan dicek kondisi fisiknya sebelum diambil dan saat dikembalikan ke toko.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. PERLENGKAPAN SIAP SEWA (Unframed Gallery di atas Putih Bersih) --}}
    @if (isset($latestProducts) && $latestProducts->isNotEmpty())
        <section class="border-t border-[#E4DDD2] bg-white py-16 sm:py-20">
            <div class="mx-auto max-w-[1360px] px-5 sm:px-8 lg:px-12">
                <div class="flex flex-wrap items-baseline justify-between gap-4">
                    <div>
                        <h2 class="font-serif text-3xl font-normal tracking-[-0.02em] text-[#1C1B18]">
                            Perlengkapan siap sewa
                        </h2>
                        <p class="mt-1.5 text-sm text-[#66625A]">
                            Pilihan alat dari berbagai toko mitra yang sedang tersedia.
                        </p>
                    </div>
                    <a href="{{ route('customer.catalog.all') }}" class="text-sm font-medium text-[#2B3E2F] underline decoration-[#E4DDD2] underline-offset-4 transition-colors hover:decoration-[#2B3E2F]">
                        Lihat semua alat &rarr;
                    </a>
                </div>

                <div class="mt-10 grid grid-cols-1 gap-x-7 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($latestProducts as $product)
                        @php
                            $readyUnits = (int) ($product->ready_units_count ?? 0);
                        @endphp
                        <article class="group flex flex-col">
                            <a
                                href="{{ route('customer.catalog.show', [$product->tenant, $product]) }}"
                                class="block aspect-[4/5] w-full overflow-hidden rounded-[4px] bg-[#F1ECE3]"
                            >
                                <img
                                    src="{{ $product->displayImageUrl() }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]"
                                >
                            </a>

                            <div class="mt-4 flex flex-1 flex-col justify-between">
                                <div>
                                    <a
                                        href="{{ route('customer.catalog.index', $product->tenant) }}"
                                        class="text-xs text-[#66625A] transition-colors hover:text-[#1C1B18]"
                                    >
                                        {{ $product->tenant->name }}
                                    </a>
                                    <h3 class="mt-1 text-[15px] font-medium leading-snug text-[#1C1B18]">
                                        <a href="{{ route('customer.catalog.show', [$product->tenant, $product]) }}" class="hover:text-[#2B3E2F]">
                                            {{ $product->name }}
                                        </a>
                                    </h3>
                                </div>

                                <div class="mt-2.5 flex items-baseline justify-between gap-2 text-sm">
                                    <p class="font-medium tabular-nums text-[#1C1B18]">
                                        Rp {{ number_format((float) $product->rental_price_per_day, 0, ',', '.') }}
                                        <span class="font-normal text-[#66625A]">/ hari</span>
                                    </p>
                                    <div class="flex items-center gap-2 text-xs">
                                        @if (($product->reviews_count ?? 0) > 0)
                                            <span class="font-medium tabular-nums text-[#9A4A28]">&#9733; {{ number_format((float) $product->reviews_avg_rating, 1) }}</span>
                                        @else
                                            <span class="text-[#9D968A]">&#9733; Baru</span>
                                        @endif
                                        <span class="{{ $readyUnits > 0 ? 'text-[#2B3E2F]' : 'text-[#9A4A28]' }}">
                                            {{ $readyUnits > 0 ? $readyUnits.' siap' : 'Penuh' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- 3. BASECAMP MITRA (Editorial Layout di atas Linen Hangat #FAF8F4) --}}
    <section class="border-t border-[#E4DDD2] bg-[#FAF8F4] py-16 sm:py-20">
        <div class="mx-auto max-w-[1360px] px-5 sm:px-8 lg:px-12">
            <div class="flex flex-wrap items-baseline justify-between gap-4">
                <div>
                    <h2 class="font-serif text-3xl font-normal tracking-[-0.02em] text-[#1C1B18]">
                        Mitra toko pilihan
                    </h2>
                    <p class="mt-1.5 text-sm text-[#66625A]">
                        Masuk ke satu toko untuk memilih beberapa alat sekaligus dalam sekali checkout.
                    </p>
                </div>
                <a href="{{ route('stores.index') }}" class="text-sm font-medium text-[#2B3E2F] underline decoration-[#E4DDD2] underline-offset-4 transition-colors hover:decoration-[#2B3E2F]">
                    Semua toko &rarr;
                </a>
            </div>

            @if (isset($featuredStores) && $featuredStores->isNotEmpty())
                <div class="mt-10 grid grid-cols-1 gap-x-8 gap-y-12 md:grid-cols-3">
                    @foreach ($featuredStores as $store)
                        <a
                            href="{{ route('customer.catalog.index', ['tenant' => $store->slug]) }}"
                            class="group flex flex-col"
                        >
                            <div class="aspect-[16/10] w-full overflow-hidden rounded-[4px] bg-[#F1ECE3]">
                                <img
                                    src="{{ $store->displayBannerUrl() }}"
                                    alt="{{ $store->name }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]"
                                >
                            </div>

                            <div class="mt-4">
                                <div class="flex items-baseline justify-between gap-2">
                                    <h3 class="font-serif text-xl font-medium text-[#1C1B18] transition-colors group-hover:text-[#2B3E2F]">
                                        {{ $store->name }}
                                    </h3>
                                    <div class="flex shrink-0 items-center gap-2 text-xs tabular-nums text-[#66625A]">
                                        @if (($store->reviews_count ?? 0) > 0)
                                            <span class="font-medium text-[#9A4A28]">&#9733; {{ number_format((float) $store->reviews_avg_rating, 1) }} ({{ $store->reviews_count }})</span>
                                        @else
                                            <span class="text-[#9D968A]">&#9733; Baru</span>
                                        @endif
                                        <span>{{ $store->products_count ?? 0 }} alat</span>
                                    </div>
                                </div>
                                <p class="mt-1 line-clamp-1 text-sm text-[#66625A]">
                                    {{ $store->address ?: 'Toko penyewaan lokal' }}
                                </p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="mt-8 text-sm text-[#66625A]">Belum ada toko aktif yang ditampilkan.</p>
            @endif
        </div>
    </section>

    {{-- 4. CATATAN RINGKAS (Tenang, Tanpa Kotak 1-2-3 Klise) --}}
    <section class="border-t border-[#E4DDD2] bg-white py-14 sm:py-16">
        <div class="mx-auto max-w-[1360px] px-5 sm:px-8 lg:px-12">
            <div class="grid gap-8 md:grid-cols-3 md:gap-12">
                <div>
                    <h3 class="font-serif text-lg font-medium text-[#1C1B18]">Stok unit yang jelas</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#66625A]">
                        Setiap tenda dan carrier tercatat per unit fisik, jadi jadwal yang sudah kamu tahan tidak akan bentrok dengan penyewa lain.
                    </p>
                </div>
                <div>
                    <h3 class="font-serif text-lg font-medium text-[#1C1B18]">Uang muka 50%, sisa di toko</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#66625A]">
                        Cukup bayar DP 50% untuk mengunci pesanan, lalu cek langsung kondisi perlengkapan bersama staf saat mengambilnya.
                    </p>
                </div>
                <div>
                    <h3 class="font-serif text-lg font-medium text-[#1C1B18]">Satu toko, banyak alat</h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#66625A]">
                        Tambahkan beberapa perlengkapan dari toko yang sama langsung dari halaman katalog tanpa berpindah-pindah halaman.
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-customer>
