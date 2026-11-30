<x-customer title="Katalog Alat — RentalOutdoor">
    @php
        $sessionCart = session('rental_cart', ['tenant_id' => null, 'items' => []]);
        $cartQuantitiesByProduct = collect($sessionCart['items'] ?? [])
            ->groupBy('product_id')
            ->map(fn ($rows) => (int) $rows->sum('quantity'));
        $totalCartUnits = (int) $cartQuantitiesByProduct->sum();
        $conflict = session('cart_tenant_conflict');
        $isSuperAdmin = auth()->check() && auth()->user()->isPlatformAdmin();
        $managedTenantIds = auth()->check()
            ? auth()->user()->tenantStaff()->where('is_active', true)->pluck('tenant_id')->map(fn ($id) => (int) $id)->all()
            : [];
    @endphp

    <section class="border-b border-[#E4DDD2] bg-[#FAF8F4] py-12 sm:py-14">
        <div class="mx-auto max-w-[1360px] px-5 sm:px-8 lg:px-12">
            <h1 class="font-serif text-4xl font-normal tracking-[-0.02em] text-[#1C1B18] sm:text-5xl">
                Katalog perlengkapan
            </h1>
            <p class="mt-2.5 max-w-xl text-[15px] text-[#66625A]">
                Bandingkan harga harian dan ketersediaan perlengkapan dari seluruh toko mitra yang aktif.
            </p>

            <form method="GET" action="{{ route('customer.catalog.all') }}" class="mt-8 flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="flex-1 border-b border-[#1C1B18] pb-2">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Cari tenda, carrier, sleeping bag, kompor..."
                        class="w-full bg-transparent py-1 text-sm text-[#1C1B18] placeholder:text-[#9D968A] focus:outline-none"
                    >
                </div>

                <select
                    name="tenant_id"
                    class="rounded-[4px] border border-[#D4CBBD] bg-white px-3.5 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none sm:w-64"
                >
                    <option value="">Semua toko</option>
                    @foreach ($tenants as $tenantOption)
                        <option value="{{ $tenantOption->id }}" @selected($selectedTenantId === (int) $tenantOption->id)>
                            {{ $tenantOption->name }}
                        </option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button type="submit" class="cursor-pointer rounded-[4px] bg-[#2B3E2F] px-5 py-2 text-sm font-medium text-white hover:bg-[#1F2E22]">
                        Cari
                    </button>
                    @if ($search !== '' || $selectedTenantId !== null)
                        <a href="{{ route('customer.catalog.all') }}" class="rounded-[4px] border border-[#D4CBBD] bg-white px-4 py-2 text-sm text-[#66625A] hover:border-[#1C1B18] hover:text-[#1C1B18]">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </section>

    <section class="bg-white py-12 sm:py-16">
        <div class="mx-auto max-w-[1360px] space-y-6 px-5 sm:px-8 lg:px-12">
            @if (session('error'))
                <div role="alert" class="rounded-[4px] border border-[#9A4A28]/40 bg-[#FDF6EE] px-4 py-3 text-sm text-[#9A4A28]">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div role="status" class="flex flex-wrap items-center justify-between gap-3 rounded-[4px] border border-[#2B3E2F]/25 bg-[#FAF8F4] px-4 py-3 text-sm text-[#1C1B18]">
                    <span>{{ session('success') }}</span>
                    <div class="flex items-center gap-3 text-xs font-medium">
                        <a href="{{ route('rental.cart.index') }}" class="text-[#66625A] underline underline-offset-4 hover:text-[#1C1B18]">
                            Keranjang ({{ $totalCartUnits }})
                        </a>
                        <a href="{{ route('checkout') }}" class="rounded-[4px] bg-[#2B3E2F] px-3 py-1.5 text-white hover:bg-[#1F2E22]">
                            Checkout &rarr;
                        </a>
                    </div>
                </div>
            @endif

            @if (is_array($conflict) && ! empty($conflict['product_id']))
                <div role="alert" class="flex flex-wrap items-center justify-between gap-4 rounded-[4px] border border-[#9A4A28]/40 bg-[#FDF6EE] px-4 py-3.5 text-sm text-[#1C1B18]">
                    <div>
                        <p class="font-medium text-[#9A4A28]">Keranjangmu berisi alat dari {{ $conflict['current_tenant_name'] ?? 'toko lain' }}.</p>
                        <p class="mt-0.5 text-xs text-[#66625A]">Satu pesanan berlaku untuk satu toko. Ganti ke <strong>{{ $conflict['incoming_tenant_name'] ?? 'toko ini' }}</strong>?</p>
                    </div>
                    <form method="POST" action="{{ route('rental.cart.add', $conflict['product_id']) }}">
                        @csrf
                        <input type="hidden" name="quantity" value="1">
                        <input type="hidden" name="replace_tenant_cart" value="1">
                        <button type="submit" class="cursor-pointer rounded-[4px] bg-[#9A4A28] px-4 py-2 text-xs font-medium text-white hover:bg-[#7f3c1f]">
                            Ya, ganti toko &amp; tambah
                        </button>
                    </form>
                </div>
            @endif

            @if ($products->isEmpty())
                <div class="rounded-[4px] border border-[#E4DDD2] bg-[#FAF8F4] p-12 text-center">
                    <p class="font-serif text-lg font-medium text-[#1C1B18]">Belum ada perlengkapan yang cocok</p>
                    <p class="mt-1 text-sm text-[#66625A]">Coba ubah kata kunci atau pilih toko lain.</p>
                </div>
            @else
                <div class="grid grid-cols-1 gap-x-7 gap-y-12 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($products as $product)
                        @php
                            $qtyInCart = (int) ($cartQuantitiesByProduct->get($product->id) ?? 0);
                            $readyUnits = (int) ($product->ready_units_count ?? 0);
                            $reachedMaxStock = $readyUnits > 0 && $qtyInCart >= $readyUnits;
                        @endphp
                        <article class="group flex flex-col">
                            <a href="{{ route('customer.catalog.show', [$product->tenant, $product]) }}" class="block aspect-[4/5] w-full overflow-hidden rounded-[4px] bg-[#F1ECE3]">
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
                                        <a href="{{ route('customer.catalog.index', $product->tenant) }}" class="truncate hover:text-[#1C1B18]">
                                            {{ $product->tenant->name }}
                                        </a>
                                        <span class="shrink-0 {{ $readyUnits > 0 ? 'text-[#2B3E2F]' : 'text-[#9A4A28]' }}">
                                            {{ $readyUnits > 0 ? $readyUnits.' siap' : 'Penuh' }}
                                        </span>
                                    </div>
                                    <h2 class="mt-1.5 text-[15px] font-medium leading-snug text-[#1C1B18]">
                                        <a href="{{ route('customer.catalog.show', [$product->tenant, $product]) }}" class="hover:text-[#2B3E2F]">
                                            {{ $product->name }}
                                        </a>
                                    </h2>
                                    <div class="mt-2 flex items-baseline justify-between gap-2 text-sm">
                                        <p class="font-medium tabular-nums text-[#1C1B18]">
                                            Rp {{ number_format((float) $product->rental_price_per_day, 0, ',', '.') }}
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
                                        href="{{ route('customer.catalog.show', [$product->tenant, $product]) }}"
                                        class="rounded-[4px] border border-[#D4CBBD] px-3.5 py-2 text-xs font-medium text-[#1C1B18] transition-colors hover:border-[#1C1B18]"
                                    >
                                        Detail
                                    </a>
                                    @auth
                                        @if (in_array((int) $product->tenant_id, $managedTenantIds, true))
                                            <a
                                                href="{{ route('tenant.products.edit', [$product->tenant, $product]) }}"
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

                <div class="pt-4">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </section>
</x-customer>
