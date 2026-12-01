<x-customer :title="$tenant->name . ' — RentalOutdoor'">
    @php
        $sessionCart = session('rental_cart', ['tenant_id' => null, 'items' => []]);
        $isCurrentTenantCart = ! empty($sessionCart['items']) && (int) ($sessionCart['tenant_id'] ?? 0) === (int) $tenant->id;
        $cartQuantitiesByProduct = collect($isCurrentTenantCart ? $sessionCart['items'] : [])
            ->groupBy('product_id')
            ->map(fn ($rows) => (int) $rows->sum('quantity'));
        $storeCartUnits = (int) $cartQuantitiesByProduct->sum();
        $storeCartTotal = collect($isCurrentTenantCart ? $sessionCart['items'] : [])->sum(fn ($item) => (float) ($item['subtotal'] ?? 0));
        $conflict = session('cart_tenant_conflict');
        $isOwnStore = auth()->check() && auth()->user()->managesTenant($tenant);
        $isSuperAdmin = auth()->check() && auth()->user()->isPlatformAdmin();
    @endphp

    {{-- Header Toko Editorial (Hangat, Tanpa Gelap/Overlay) --}}
    <section class="border-b border-[#E4DDD2] bg-[#FAF8F4] py-10 sm:py-12">
        <div class="mx-auto max-w-[1360px] px-5 sm:px-8 lg:px-12">
            <nav aria-label="Breadcrumb" class="mb-6 text-xs text-[#66625A]">
                <a href="{{ route('stores.index') }}" class="hover:text-[#1C1B18]">Toko Rental</a>
                <span class="mx-2">/</span>
                <span class="text-[#1C1B18]">{{ $tenant->name }}</span>
            </nav>

            <div class="grid items-center gap-8 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <div class="flex items-center gap-4">
                        @if ($tenant->logoUrl())
                            <img src="{{ $tenant->logoUrl() }}" alt="Logo {{ $tenant->name }}" class="h-14 w-14 rounded-[4px] border border-[#E4DDD2] object-cover">
                        @endif
                        <div>
                            <h1 class="font-serif text-3xl font-normal tracking-[-0.02em] text-[#1C1B18] sm:text-4xl">
                                {{ $tenant->name }}
                            </h1>
                            <div class="mt-1.5 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-[#66625A]">
                                @if ($tenant->address ?? $tenant->city)
                                    <span>{{ $tenant->address ?? $tenant->city }}</span>
                                @endif
                                @if ($tenant->googleMapsUrl())
                                    <span class="text-[#D4CBBD]">&middot;</span>
                                    <a
                                        href="{{ $tenant->googleMapsUrl() }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 font-medium text-[#2B3E2F] underline decoration-[#D4CBBD] underline-offset-4 transition-colors hover:decoration-[#2B3E2F]"
                                    >
                                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                                            <circle cx="12" cy="10" r="3"/>
                                        </svg>
                                        <span>Lihat di Google Maps</span>
                                    </a>
                                @endif
                                @if (($tenant->reviews_count ?? 0) > 0)
                                    <span class="text-[#D4CBBD]">&middot;</span>
                                    <a
                                        href="#ulasan-toko"
                                        class="inline-flex items-center gap-1 font-medium tabular-nums text-[#9A4A28] underline decoration-[#E4DDD2] underline-offset-4 transition-colors hover:decoration-[#9A4A28]"
                                    >
                                        <span>&#9733; {{ number_format((float) $tenant->reviews_avg_rating, 1) }}</span>
                                        <span class="font-normal text-[#66625A]">({{ $tenant->reviews_count }} ulasan)</span>
                                    </a>
                                @else
                                    <span class="text-[#D4CBBD]">&middot;</span>
                                    <a href="#ulasan-toko" class="text-[#9D968A] hover:text-[#1C1B18]">&#9733; Belum ada ulasan</a>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($isCurrentTenantCart)
                        <div class="mt-6 flex flex-wrap items-center justify-between gap-4 rounded-[4px] border border-[#2B3E2F]/30 bg-white px-4 py-3.5">
                            <div class="text-sm">
                                <p class="font-medium text-[#1C1B18]">{{ $storeCartUnits }} unit dipilih di toko ini</p>
                                <p class="text-xs tabular-nums text-[#66625A]">Estimasi Rp {{ number_format($storeCartTotal, 0, ',', '.') }} / hari</p>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <a
                                    href="{{ route('rental.cart.index') }}"
                                    class="rounded-[4px] border border-[#D4CBBD] bg-white px-3.5 py-2 text-xs font-medium text-[#1C1B18] hover:border-[#1C1B18]"
                                >
                                    Lihat keranjang
                                </a>
                                <a
                                    href="{{ route('checkout') }}"
                                    class="rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-xs font-medium text-white hover:bg-[#1F2E22]"
                                >
                                    Lanjut checkout &rarr;
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="lg:col-span-5">
                    <div class="aspect-[16/9] w-full overflow-hidden rounded-[4px] bg-[#F1ECE3]">
                        <img
                            src="{{ $tenant->displayBannerUrl() }}"
                            alt="Banner {{ $tenant->name }}"
                            class="h-full w-full object-cover"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white py-10 sm:py-12">
        <div class="mx-auto max-w-[1360px] px-5 sm:px-8 lg:px-12">
            {{-- Notifikasi --}}
            @if (session('error'))
                <div role="alert" class="mb-6 rounded-[4px] border border-[#9A4A28]/40 bg-[#FDF6EE] px-4 py-3 text-sm text-[#9A4A28]">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div role="status" class="mb-6 flex flex-wrap items-center justify-between gap-3 rounded-[4px] border border-[#2B3E2F]/25 bg-[#FAF8F4] px-4 py-3 text-sm text-[#1C1B18]">
                    <span>{{ session('success') }}</span>
                    <div class="flex items-center gap-3 text-xs font-medium">
                        <a href="{{ route('rental.cart.index') }}" class="text-[#66625A] underline underline-offset-4 hover:text-[#1C1B18]">
                            Keranjang ({{ $storeCartUnits }})
                        </a>
                        <a href="{{ route('checkout') }}" class="rounded-[4px] bg-[#2B3E2F] px-3 py-1.5 text-white hover:bg-[#1F2E22]">
                            Checkout &rarr;
                        </a>
                    </div>
                </div>
            @endif

            @if (is_array($conflict) && ! empty($conflict['product_id']))
                <div role="alert" class="mb-6 flex flex-wrap items-center justify-between gap-4 rounded-[4px] border border-[#9A4A28]/40 bg-[#FDF6EE] px-4 py-3.5 text-sm text-[#1C1B18]">
                    <div>
                        <p class="font-medium text-[#9A4A28]">Keranjangmu masih berisi alat dari {{ $conflict['current_tenant_name'] ?? 'toko lain' }}.</p>
                        <p class="mt-0.5 text-xs text-[#66625A]">Satu pesanan hanya untuk satu toko. Ganti isi keranjang ke <strong>{{ $tenant->name }}</strong>?</p>
                    </div>
                    <form method="POST" action="{{ route('rental.cart.add', $conflict['product_id']) }}">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="replace_tenant_cart" value="1">
                        <button type="submit" class="cursor-pointer rounded-[4px] bg-[#9A4A28] px-4 py-2 text-xs font-medium text-white hover:bg-[#7f3c1f]">
                            Ya, ganti ke toko ini
                        </button>
                    </form>
                </div>
            @endif

            {{-- Filter Bar Ringkas --}}
            <form method="GET" action="{{ route('customer.catalog.index', $tenant) }}" class="mb-10 flex flex-col gap-3 border-b border-[#E4DDD2] pb-6 sm:flex-row sm:items-center">
                <input
                    type="text"
                    name="q"
                    value="{{ $search ?? '' }}"
                    placeholder="Cari tenda, carrier, sleeping bag..."
                    aria-label="Cari produk"
                    class="w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3.5 py-2 text-sm text-[#1C1B18] placeholder:text-[#9D968A] focus:border-[#2B3E2F] focus:bg-white focus:outline-none sm:max-w-xs"
                >

                <select
                    name="category"
                    aria-label="Filter kategori"
                    class="w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3.5 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none sm:max-w-xs"
                >
                    <option value="">Semua kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(isset($selectedCategory) && (int) $selectedCategory === (int) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="cursor-pointer rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-sm font-medium text-white hover:bg-[#1F2E22]">
                        Filter
                    </button>
                    @if(!empty($search) || !empty($selectedCategory))
                        <a href="{{ route('customer.catalog.index', $tenant) }}" class="rounded-[4px] border border-[#D4CBBD] px-4 py-2 text-sm text-[#66625A] hover:border-[#1C1B18] hover:text-[#1C1B18]">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            {{-- Daftar Produk Unframed Editorial --}}
            @if($products->isEmpty())
                <div class="rounded-[4px] border border-[#E4DDD2] bg-[#FAF8F4] p-12 text-center">
                    <p class="font-serif text-lg font-medium text-[#1C1B18]">Perlengkapan tidak ditemukan</p>
                    <p class="mt-1 text-sm text-[#66625A]">Coba ubah kategori atau kata kunci pencarian.</p>
                </div>
            @else
                <div class="grid grid-cols-1 gap-x-7 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($products as $product)
                        @php
                            $qtyInCart = (int) ($cartQuantitiesByProduct->get($product->id) ?? 0);
                            $readyUnits = (int) ($product->ready_units_count ?? 0);
                            $reachedMaxStock = $readyUnits > 0 && $qtyInCart >= $readyUnits;
                        @endphp
                        <article class="group flex flex-col">
                            <a href="{{ route('customer.catalog.show', [$tenant, $product]) }}" class="block aspect-[4/5] w-full overflow-hidden rounded-[4px] bg-[#F1ECE3]">
                                <img
                                    src="{{ $product->displayImageUrl() }}"
                                    alt="{{ $product->name }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]"
                                >
                            </a>

                            <div class="mt-4 flex flex-1 flex-col justify-between">
                                <div>
                                    <div class="flex items-center justify-between gap-2 text-xs text-[#66625A]">
                                        <span>{{ $product->category?->name ?? 'Perlengkapan' }}</span>
                                        <span class="{{ $readyUnits > 0 ? 'text-[#2B3E2F]' : 'text-[#9A4A28]' }}">
                                            {{ $readyUnits > 0 ? $readyUnits.' unit siap' : 'Stok penuh' }}
                                            @if ($qtyInCart > 0)
                                                &middot; {{ $qtyInCart }} di keranjang
                                            @endif
                                        </span>
                                    </div>
                                    <h2 class="mt-1.5 text-[15px] font-medium leading-snug text-[#1C1B18]">
                                        <a href="{{ route('customer.catalog.show', [$tenant, $product]) }}" class="hover:text-[#2B3E2F]">
                                            {{ $product->name }}
                                        </a>
                                    </h2>
                                    <div class="mt-2 flex items-baseline justify-between gap-2 text-sm">
                                        <p class="font-medium tabular-nums text-[#1C1B18]">
                                            Rp {{ number_format($product->rental_price_per_day ?? $product->daily_price ?? $product->price ?? 0, 0, ',', '.') }}
                                            <span class="font-normal text-[#66625A]">/ hari</span>
                                        </p>
                                        @if (($product->reviews_count ?? 0) > 0)
                                            <span class="text-xs font-medium tabular-nums text-[#9A4A28]">
                                                &#9733; {{ number_format((float) $product->reviews_avg_rating, 1) }}
                                            </span>
                                        @else
                                            <span class="text-xs text-[#9D968A]">&#9733; Baru</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-4 flex items-center gap-2">
                                    <a
                                        href="{{ route('customer.catalog.show', [$tenant, $product]) }}"
                                        class="rounded-[4px] border border-[#D4CBBD] px-3.5 py-2 text-xs font-medium text-[#1C1B18] transition-colors hover:border-[#1C1B18]"
                                    >
                                        Detail
                                    </a>

                                    @auth
                                        @if ($isOwnStore)
                                            <a
                                                href="{{ route('tenant.products.edit', [$tenant, $product]) }}"
                                                class="flex-1 rounded-[4px] border border-[#2B3E2F] bg-[#FAF8F4] px-3 py-2 text-center text-xs font-medium text-[#2B3E2F] transition-colors hover:bg-[#2B3E2F] hover:text-white"
                                            >
                                                Kelola produk
                                            </a>
                                        @elseif ($isSuperAdmin)
                                            <span class="flex-1 rounded-[4px] border border-[#E4DDD2] bg-[#FAF8F4] px-3 py-2 text-center text-xs text-[#9D968A]">
                                                Mode pengawas
                                            </span>
                                        @else
                                            <form method="POST" action="{{ route('rental.cart.add', $product) }}" class="flex-1">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button
                                                    type="submit"
                                                    @disabled($readyUnits < 1 || $reachedMaxStock)
                                                    class="w-full cursor-pointer rounded-[4px] bg-[#2B3E2F] px-3 py-2 text-center text-xs font-medium text-white transition-colors hover:bg-[#1F2E22] disabled:cursor-not-allowed disabled:bg-[#E4DDD2] disabled:text-[#9D968A]"
                                                >
                                                    @if ($readyUnits < 1)
                                                        Stok penuh
                                                    @elseif ($reachedMaxStock)
                                                        Maksimal ({{ $qtyInCart }}/{{ $readyUnits }})
                                                    @elseif ($qtyInCart > 0)
                                                        + Tambah lagi
                                                    @else
                                                        + Keranjang
                                                    @endif
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <a
                                            href="{{ route('login') }}"
                                            class="flex-1 rounded-[4px] bg-[#2B3E2F] px-3 py-2 text-center text-xs font-medium text-white transition-colors hover:bg-[#1F2E22]"
                                        >
                                            + Keranjang
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-10">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </section>

    {{-- Seksi Ulasan Penyewa Toko --}}
    @php
        $totalStoreReviews = (int) ($tenant->reviews_count ?? 0);
        $avgStoreRating = $totalStoreReviews > 0 ? round((float) $tenant->reviews_avg_rating, 1) : null;
    @endphp
    <section id="ulasan-toko" class="scroll-mt-20 border-t border-[#E4DDD2] bg-[#FAF8F4] py-14 sm:py-16">
        <div class="mx-auto max-w-[1360px] px-5 sm:px-8 lg:px-12">
            <div class="grid gap-10 lg:grid-cols-12">
                {{-- Kiri: Ringkasan Skor & Distribusi Bintang --}}
                <div class="lg:col-span-4">
                    <h2 class="font-serif text-3xl font-normal tracking-[-0.02em] text-[#1C1B18]">
                        Ulasan penyewa
                    </h2>

                    @if ($avgStoreRating !== null)
                        <div class="mt-4 flex items-baseline gap-2.5">
                            <span class="font-serif text-5xl font-normal tabular-nums text-[#1C1B18]">{{ number_format($avgStoreRating, 1) }}</span>
                            <span class="text-sm text-[#66625A]">dari 5.0 &middot; {{ $totalStoreReviews }} ulasan</span>
                        </div>

                        <div class="mt-6 space-y-2">
                            @for ($star = 5; $star >= 1; $star--)
                                @php
                                    $starCount = (int) (($ratingCounts ?? collect())->get($star) ?? 0);
                                    $pct = $totalStoreReviews > 0 ? round(($starCount / $totalStoreReviews) * 100) : 0;
                                @endphp
                                <div class="flex items-center gap-3 text-xs">
                                    <span class="w-10 shrink-0 tabular-nums text-[#66625A]">{{ $star }} &#9733;</span>
                                    <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-[#E4DDD2]">
                                        <div class="h-full bg-[#9A4A28]" style="width: {{ $pct }}%"></div>
                                    </div>
                                    <span class="w-6 shrink-0 text-right tabular-nums text-[#66625A]">{{ $starCount }}</span>
                                </div>
                            @endfor
                        </div>
                    @else
                        <p class="mt-3 text-sm leading-relaxed text-[#66625A]">
                            Belum ada ulasan untuk {{ $tenant->name }}. Pelanggan dapat menulis ulasan setelah menyelesaikan penyewaan.
                        </p>
                    @endif
                </div>

                {{-- Kanan: Daftar Kartu Ulasan --}}
                <div class="lg:col-span-8">
                    @if (($storeReviews ?? collect())->isNotEmpty())
                        <div class="grid gap-5 sm:grid-cols-2">
                            @foreach ($storeReviews as $review)
                                <article class="flex flex-col justify-between rounded-[4px] border border-[#E4DDD2] bg-white p-5">
                                    <div>
                                        <div class="flex items-center justify-between gap-3">
                                            <div class="flex items-center gap-3">
                                                @if ($review->user?->avatarUrl())
                                                    <img
                                                        src="{{ $review->user->avatarUrl() }}"
                                                        alt="{{ $review->user->name }}"
                                                        class="h-9 w-9 shrink-0 rounded-full border border-[#E4DDD2] object-cover"
                                                    >
                                                @else
                                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#2B3E2F] text-xs font-semibold text-white">
                                                        {{ $review->user?->initials() ?? 'P' }}
                                                    </span>
                                                @endif
                                                <div>
                                                    <p class="text-sm font-medium text-[#1C1B18]">
                                                        {{ $review->user?->name ?? 'Penyewa' }}
                                                    </p>
                                                    <p class="text-xs text-[#9D968A]">
                                                        {{ $review->created_at?->format('d M Y') }}
                                                    </p>
                                                </div>
                                            </div>
                                            <span class="text-xs font-medium tabular-nums text-[#9A4A28]">
                                                &#9733; {{ $review->rating }}/5
                                            </span>
                                        </div>

                                        @if ($review->comment)
                                            <p class="mt-3.5 text-sm leading-relaxed text-[#4C4942]">
                                                {{ $review->comment }}
                                            </p>
                                        @endif
                                    </div>

                                    @if ($review->product)
                                        <div class="mt-4 border-t border-[#E4DDD2] pt-3 text-xs text-[#66625A]">
                                            Alat:
                                            <a
                                                href="{{ route('customer.catalog.show', [$tenant, $review->product]) }}"
                                                class="font-medium text-[#2B3E2F] hover:underline"
                                            >
                                                {{ $review->product->name }}
                                            </a>
                                        </div>
                                    @endif
                                </article>
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-[4px] border border-[#E4DDD2] bg-white p-8 text-center text-sm text-[#66625A]">
                            Ulasan penyewa akan tampil di sini setelah ada pesanan yang selesai.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
</x-customer>
