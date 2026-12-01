<x-customer :title="$product->name . ' — ' . $tenant->name">
    @php
        $readyUnits = (int) ($product->ready_units_count ?? 0);
        $sessionCart = session('rental_cart', ['tenant_id' => null, 'items' => []]);
        $qtyInCart = ! empty($sessionCart['items']) && (int) ($sessionCart['tenant_id'] ?? 0) === (int) $tenant->id
            ? (int) collect($sessionCart['items'])->where('product_id', $product->id)->sum('quantity')
            : 0;
        $reachedMaxStock = $readyUnits > 0 && $qtyInCart >= $readyUnits;

        $galleryUrls = $product->images
            ->map(fn ($img) => $img->publicUrl())
            ->filter()
            ->values();

        if ($galleryUrls->isEmpty()) {
            $galleryUrls = collect([$product->displayImageUrl()]);
        }

        $reviewsCount = (int) ($product->reviews_count ?? 0);
        $avgRating = $reviewsCount > 0 ? round((float) $product->reviews_avg_rating, 1) : null;

        $openHours = is_array($tenant->operational_hours) && ! empty($tenant->operational_hours['open'])
            ? $tenant->operational_hours['open'].' – '.($tenant->operational_hours['close'] ?? '21:00')
            : '08:00 – 21:00';

        $isOwnStore = auth()->check() && auth()->user()->managesTenant($tenant);
        $isSuperAdmin = auth()->check() && auth()->user()->isPlatformAdmin();
    @endphp

    <div class="bg-white py-10 sm:py-14">
        <div class="mx-auto max-w-[1280px] px-5 sm:px-8 lg:px-12">
            <nav aria-label="Breadcrumb" class="mb-8 text-xs text-[#66625A]">
                <a href="{{ route('stores.index') }}" class="hover:text-[#1C1B18]">Toko Rental</a>
                <span class="mx-2">/</span>
                <a href="{{ route('customer.catalog.index', $tenant) }}" class="hover:text-[#1C1B18]">{{ $tenant->name }}</a>
                <span class="mx-2">/</span>
                <span class="text-[#1C1B18]">{{ $product->name }}</span>
            </nav>

            <div class="grid gap-10 lg:grid-cols-12 lg:gap-14">
                {{-- Foto Produk & Galeri Multi-Foto --}}
                <div class="lg:col-span-7">
                    <div class="aspect-[4/3] w-full overflow-hidden rounded-[4px] bg-[#F1ECE3] sm:aspect-[5/4]">
                        <img
                            id="product-main-photo"
                            src="{{ $galleryUrls->first() }}"
                            alt="{{ $product->name }}"
                            class="h-full w-full object-cover"
                        >
                    </div>

                    @if ($galleryUrls->count() > 1)
                        <div class="mt-3 grid grid-cols-4 gap-3 sm:grid-cols-5" id="product-gallery-thumbs">
                            @foreach ($galleryUrls as $index => $photoUrl)
                                <button
                                    type="button"
                                    data-photo-url="{{ $photoUrl }}"
                                    class="product-thumb aspect-square cursor-pointer overflow-hidden rounded-[4px] border bg-[#F1ECE3] transition-colors {{ $index === 0 ? 'border-[#2B3E2F] ring-1 ring-[#2B3E2F]' : 'border-[#E4DDD2] hover:border-[#66625A]' }}"
                                >
                                    <img
                                        src="{{ $photoUrl }}"
                                        alt="Foto {{ $index + 1 }} {{ $product->name }}"
                                        class="h-full w-full object-cover"
                                    >
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Detail & Panel Sewa --}}
                <div class="flex flex-col justify-between lg:col-span-5">
                    <div>
                        <div class="flex items-center justify-between gap-2 text-xs text-[#66625A]">
                            <span>{{ $product->category?->name ?? 'Perlengkapan outdoor' }}</span>
                            <span class="font-medium {{ $readyUnits > 0 ? 'text-[#2B3E2F]' : 'text-[#9A4A28]' }}">
                                {{ $readyUnits > 0 ? $readyUnits.' unit tersedia' : 'Stok sedang penuh' }}
                            </span>
                        </div>

                        <h1 class="mt-2 font-serif text-3xl font-normal tracking-[-0.02em] text-[#1C1B18] sm:text-4xl">
                            {{ $product->name }}
                        </h1>

                        {{-- Rating & Nama Toko --}}
                        <div class="mt-2.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-[#66625A]">
                            <span>
                                Toko: <a href="{{ route('customer.catalog.index', $tenant) }}" class="font-medium text-[#1C1B18] underline decoration-[#E4DDD2] underline-offset-4 hover:decoration-[#1C1B18]">{{ $tenant->name }}</a>
                            </span>
                            <span class="text-[#D4CBBD]">&middot;</span>
                            <a href="#ulasan-produk" class="inline-flex items-center gap-1 text-[#1C1B18] hover:text-[#2B3E2F]">
                                <svg class="h-4 w-4 text-[#9A4A28]" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                    <path fill-rule="evenodd" d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z" clip-rule="evenodd" />
                                </svg>
                                @if ($avgRating !== null)
                                    <span class="font-medium tabular-nums">{{ number_format($avgRating, 1) }}</span>
                                    <span class="text-[#66625A]">({{ $reviewsCount }} ulasan)</span>
                                @else
                                    <span class="text-xs text-[#66625A]">Belum ada ulasan</span>
                                @endif
                            </a>
                        </div>

                        <div class="mt-6 border-y border-[#E4DDD2] py-5">
                            <p class="text-2xl font-semibold tabular-nums text-[#1C1B18]">
                                Rp {{ number_format($product->rental_price_per_day ?? $product->daily_price ?? $product->price ?? 0, 0, ',', '.') }}
                                <span class="text-sm font-normal text-[#66625A]">/ hari</span>
                            </p>
                            @if (($product->deposit_fee ?? 0) > 0)
                                <p class="mt-1 text-xs text-[#66625A]">
                                    Deposit jaminan: Rp {{ number_format($product->deposit_fee, 0, ',', '.') }}
                                </p>
                            @endif
                        </div>

                        <div class="mt-6">
                            <h2 class="text-xs font-semibold uppercase tracking-[0.12em] text-[#66625A]">Tentang perlengkapan</h2>
                            <div class="mt-2.5 whitespace-pre-line text-sm leading-relaxed text-[#4C4942]">
                                {{ $product->description ?: 'Tidak ada deskripsi tambahan.' }}
                            </div>
                        </div>

                        {{-- Informasi Toko & Ketentuan Sewa --}}
                        <div class="mt-6 rounded-[4px] border border-[#E4DDD2] bg-[#FAF8F4] p-4 text-xs text-[#4C4942]">
                            <h2 class="font-semibold uppercase tracking-[0.1em] text-[#1C1B18]">Info toko &amp; ketentuan sewa</h2>
                            <dl class="mt-3 space-y-2">
                                <div class="flex justify-between gap-4">
                                    <dt class="text-[#66625A]">Lokasi pengambilan</dt>
                                    <dd class="text-right font-medium text-[#1C1B18]">
                                        <span>{{ $tenant->address ?: 'Sesuai alamat toko' }}</span>
                                        @if ($tenant->googleMapsUrl())
                                            <a
                                                href="{{ $tenant->googleMapsUrl() }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="mt-0.5 inline-flex items-center gap-1 text-[11px] font-semibold text-[#2B3E2F] underline decoration-[#D4CBBD] underline-offset-2 hover:decoration-[#2B3E2F]"
                                            >
                                                <svg class="h-3 w-3 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                                                    <circle cx="12" cy="10" r="3"/>
                                                </svg>
                                                <span>Buka di Google Maps</span>
                                            </a>
                                        @endif
                                    </dd>
                                </div>
                                <div class="flex justify-between gap-4">
                                    <dt class="text-[#66625A]">Jam operasional</dt>
                                    <dd class="text-right font-medium tabular-nums text-[#1C1B18]">{{ $openHours }} WIB</dd>
                                </div>
                                <div class="flex justify-between gap-4">
                                    <dt class="text-[#66625A]">Pembayaran</dt>
                                    <dd class="text-right font-medium text-[#1C1B18]">DP 50% online, pelunasan di toko</dd>
                                </div>
                                <div class="flex justify-between gap-4">
                                    <dt class="text-[#66625A]">Syarat ambil alat</dt>
                                    <dd class="text-right font-medium text-[#1C1B18]">Identitas asli (KTP/SIM) &amp; cek kondisi</dd>
                                </div>
                            </dl>
                        </div>
                    </div>

                    <div class="mt-6 rounded-[4px] border border-[#E4DDD2] bg-[#FAF8F4] p-5">
                        @if (session('error'))
                            <div role="alert" class="mb-4 rounded-[4px] border border-[#9A4A28]/40 bg-[#FDF6EE] px-3.5 py-2.5 text-xs text-[#9A4A28]">
                                {{ session('error') }}
                            </div>
                        @endif

                        @if (session('success'))
                            <div class="mb-4 flex flex-wrap items-center justify-between gap-2 rounded-[4px] border border-[#2B3E2F]/25 bg-white px-3.5 py-2.5 text-xs text-[#1C1B18]">
                                <span>{{ session('success') }}</span>
                                <div class="flex items-center gap-3 font-medium">
                                    <a href="{{ route('customer.catalog.index', $tenant) }}" class="text-[#66625A] underline">+ Alat lain</a>
                                    <a href="{{ route('checkout') }}" class="text-[#2B3E2F] underline">Checkout &rarr;</a>
                                </div>
                            </div>
                        @endif

                        @if (session('cart_tenant_conflict'))
                            <div class="mb-4 rounded-[4px] border border-[#9A4A28]/40 bg-[#FDF6EE] px-3.5 py-2.5 text-xs text-[#1C1B18]">
                                Keranjangmu berisi alat dari <strong>{{ session('cart_tenant_conflict.current_tenant_name') ?? 'toko lain' }}</strong>. Klik tombol di bawah untuk beralih ke <strong>{{ $tenant->name }}</strong>.
                            </div>
                        @endif

                        @auth
                            @if ($isOwnStore)
                                <p class="text-xs leading-relaxed text-[#66625A]">
                                    Ini adalah perlengkapan milik toko Anda sendiri. Pemilik atau staf toko tidak dapat menyewa dari tokonya sendiri.
                                </p>
                                <a
                                    href="{{ route('tenant.products.edit', [$tenant, $product]) }}"
                                    class="mt-3 block w-full rounded-[4px] bg-[#2B3E2F] px-5 py-3 text-center text-sm font-medium text-white hover:bg-[#1F2E22]"
                                >
                                    Kelola produk di panel toko &rarr;
                                </a>
                            @elseif ($isSuperAdmin)
                                <p class="text-xs leading-relaxed text-[#66625A]">
                                    Akun Super Admin khusus untuk pengawasan platform dan tidak dapat melakukan penyewaan.
                                </p>
                                <a
                                    href="{{ route('admin.dashboard') }}"
                                    class="mt-3 block w-full rounded-[4px] border border-[#9A4A28] bg-white px-5 py-2.5 text-center text-sm font-medium text-[#9A4A28] hover:bg-[#FDF6EE]"
                                >
                                    Buka Panel Super Admin &rarr;
                                </a>
                            @else
                                <div class="flex flex-col gap-2.5">
                                    <form action="{{ route('rental.cart.add', $product) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        <input type="hidden" name="redirect_to" value="checkout">
                                        @if (session('cart_tenant_conflict'))
                                            <input type="hidden" name="replace_tenant_cart" value="1">
                                        @endif
                                        <button
                                            type="submit"
                                            @disabled($readyUnits < 1)
                                            class="w-full cursor-pointer rounded-[4px] bg-[#2B3E2F] px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-[#1F2E22] disabled:cursor-not-allowed disabled:bg-[#E4DDD2] disabled:text-[#9D968A]"
                                        >
                                            Sewa sekarang
                                        </button>
                                    </form>

                                    <form action="{{ route('rental.cart.add', $product) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="quantity" value="1">
                                        @if (session('cart_tenant_conflict'))
                                            <input type="hidden" name="replace_tenant_cart" value="1">
                                        @endif
                                        <button
                                            type="submit"
                                            @disabled($readyUnits < 1 || ($reachedMaxStock && ! session('cart_tenant_conflict')))
                                            class="w-full cursor-pointer rounded-[4px] border border-[#2B3E2F] bg-white px-5 py-3 text-sm font-medium text-[#2B3E2F] transition-colors hover:bg-[#FAF8F4] disabled:cursor-not-allowed disabled:border-[#E4DDD2] disabled:text-[#9D968A]"
                                        >
                                            @if (session('cart_tenant_conflict'))
                                                Ganti toko &amp; masukkan keranjang
                                            @elseif ($reachedMaxStock)
                                                Maksimal stok di keranjang ({{ $qtyInCart }}/{{ $readyUnits }})
                                            @else
                                                + Masukkan ke keranjang
                                            @endif
                                        </button>
                                    </form>
                                </div>
                            @endif
                        @else
                            <div class="flex flex-col gap-2.5">
                                <a href="{{ route('login') }}" class="w-full rounded-[4px] bg-[#2B3E2F] px-5 py-3 text-center text-sm font-medium text-white hover:bg-[#1F2E22]">
                                    Masuk untuk menyewa
                                </a>
                                <a href="{{ route('register') }}" class="w-full rounded-[4px] border border-[#D4CBBD] bg-white px-5 py-2.5 text-center text-sm text-[#1C1B18] hover:border-[#1C1B18]">
                                    Daftar akun baru
                                </a>
                            </div>
                        @endauth
                    </div>
                </div>
            </div>

            {{-- Seksi Ulasan Penyewa --}}
            <section id="ulasan-produk" class="mt-16 border-t border-[#E4DDD2] pt-12">
                <div class="flex flex-wrap items-baseline justify-between gap-4">
                    <div>
                        <h2 class="font-serif text-2xl font-normal text-[#1C1B18]">Ulasan penyewa</h2>
                        <p class="mt-1 text-sm text-[#66625A]">
                            @if ($avgRating !== null)
                                Rata-rata <strong class="text-[#1C1B18]">{{ number_format($avgRating, 1) }} / 5.0</strong> dari {{ $reviewsCount }} ulasan penyewa sebelumnya.
                            @else
                                Belum ada ulasan untuk perlengkapan ini. Ulasan dapat ditulis setelah pesanan selesai.
                            @endif
                        </p>
                    </div>
                </div>

                @if ($product->reviews->isNotEmpty())
                    <div class="mt-8 grid gap-6 md:grid-cols-2">
                        @foreach ($product->reviews as $review)
                            <article class="rounded-[4px] border border-[#E4DDD2] bg-[#FAF8F4] p-5">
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
                                    <span class="inline-flex items-center gap-1 text-xs font-medium text-[#9A4A28]">
                                        &#9733; {{ $review->rating }}/5
                                    </span>
                                </div>
                                @if ($review->comment)
                                    <p class="mt-3 text-sm leading-relaxed text-[#4C4942]">
                                        {{ $review->comment }}
                                    </p>
                                @endif
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>

    @if ($galleryUrls->count() > 1)
        <script>
            (function () {
                const mainPhoto = document.getElementById('product-main-photo');
                const thumbs = document.querySelectorAll('.product-thumb');
                if (!mainPhoto || !thumbs.length) return;

                thumbs.forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        const url = btn.getAttribute('data-photo-url');
                        if (!url) return;
                        mainPhoto.src = url;
                        thumbs.forEach(function (t) {
                            t.classList.remove('border-[#2B3E2F]', 'ring-1', 'ring-[#2B3E2F]');
                            t.classList.add('border-[#E4DDD2]');
                        });
                        btn.classList.remove('border-[#E4DDD2]');
                        btn.classList.add('border-[#2B3E2F]', 'ring-1', 'ring-[#2B3E2F]');
                    });
                });
            })();
        </script>
    @endif
</x-customer>
