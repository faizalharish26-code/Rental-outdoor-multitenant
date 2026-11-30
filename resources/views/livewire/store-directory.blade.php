<div>
    <div class="bg-[#FAF8F4] text-[#1C1B18]">
        {{-- Header Direktori Toko Rental (Tenang & Natural) --}}
        <section class="border-b border-[#E4DDD2] bg-[#FAF8F4] py-12 sm:py-16">
            <div class="mx-auto max-w-[1360px] px-5 sm:px-8 lg:px-12">
                <div class="flex flex-col justify-between gap-6 lg:flex-row lg:items-end">
                    <div class="max-w-xl">
                        <h1 class="font-serif text-4xl font-normal tracking-[-0.02em] text-[#1C1B18] sm:text-5xl">
                            Toko rental outdoor
                        </h1>
                        <p class="mt-3 text-[15px] leading-relaxed text-[#66625A]">
                            Temukan toko penyewaan di dekat jalur pendakian atau kotamu, lalu pilih perlengkapan langsung dari katalognya.
                        </p>
                    </div>
                    <p class="text-sm text-[#66625A]">
                        Menampilkan <span class="font-medium text-[#1C1B18]">{{ $stores->count() }}</span> toko aktif
                    </p>
                </div>

                {{-- Bar Pencarian & Pengurutan Ringan --}}
                <div class="mt-8 flex flex-col gap-4 sm:flex-row sm:items-end">
                    <div class="flex flex-1 items-center border-b border-[#1C1B18] pb-2">
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="search"
                            placeholder="Cari nama toko, lokasi, atau jenis alat..."
                            class="w-full bg-transparent py-1 text-sm text-[#1C1B18] placeholder:text-[#9D968A] focus:outline-none"
                        >
                        @if ($search !== '')
                            <button
                                type="button"
                                wire:click="clearSearch"
                                class="cursor-pointer pl-3 text-xs text-[#66625A] hover:text-[#1C1B18]"
                            >
                                Hapus
                            </button>
                        @endif
                    </div>

                    <div class="flex items-center gap-3">
                        <select
                            wire:model.live="sortBy"
                            aria-label="Urutkan Toko"
                            class="cursor-pointer rounded-[4px] border border-[#D4CBBD] bg-white px-3.5 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                        >
                            <option value="recommended">Urutkan: Terbaru</option>
                            <option value="items">Alat terbanyak</option>
                            <option value="name">Nama toko (A-Z)</option>
                        </select>

                        @if ($hasIsOpenColumn)
                            <button
                                type="button"
                                wire:click="toggleOpenOnly"
                                class="cursor-pointer rounded-[4px] border px-3.5 py-2 text-sm transition-colors {{ $openOnly ? 'border-[#2B3E2F] bg-[#2B3E2F] text-white' : 'border-[#D4CBBD] bg-white text-[#1C1B18] hover:border-[#2B3E2F]' }}"
                            >
                                Buka sekarang
                            </button>
                        @endif
                    </div>
                </div>

                @if ($cities->isNotEmpty())
                    <div class="mt-5 flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            wire:click="selectCity('Semua')"
                            class="cursor-pointer rounded-[4px] border px-3 py-1.5 text-xs transition-colors {{ $city === 'Semua' ? 'border-[#2B3E2F] bg-[#2B3E2F] text-white' : 'border-[#E4DDD2] bg-white text-[#66625A] hover:border-[#2B3E2F] hover:text-[#1C1B18]' }}"
                        >
                            Semua kota
                        </button>
                        @foreach ($cities as $cityOption)
                            <button
                                type="button"
                                wire:click="selectCity('{{ $cityOption }}')"
                                class="cursor-pointer rounded-[4px] border px-3 py-1.5 text-xs transition-colors {{ $city === $cityOption ? 'border-[#2B3E2F] bg-[#2B3E2F] text-white' : 'border-[#E4DDD2] bg-white text-[#66625A] hover:border-[#2B3E2F] hover:text-[#1C1B18]' }}"
                            >
                                {{ $cityOption }}
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        {{-- Daftar Toko (Unframed Editorial Cards di atas Putih Bersih) --}}
        <section class="bg-white py-14 sm:py-16">
            <div class="mx-auto max-w-[1360px] px-5 sm:px-8 lg:px-12">
                @if ($stores->isNotEmpty())
                    <div class="grid grid-cols-1 gap-x-8 gap-y-12 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($stores as $store)
                            @php
                                $isOpen = $hasIsOpenColumn ? (bool) $store->is_open : true;
                                $cityText = $hasCityColumn && filled($store->city) ? $store->city : 'Toko lokal';
                                $addressText = $hasAddressColumn && filled($store->address) ? $store->address : 'Katalog online tersedia';
                                $productNames = $store->products->pluck('name')->take(3)->implode(', ');
                            @endphp

                            <article wire:key="store-{{ $store->id }}" class="group flex flex-col justify-between">
                                <div>
                                    <a href="{{ route('customer.catalog.index', ['tenant' => $store->slug]) }}" class="block aspect-[16/10] w-full overflow-hidden rounded-[4px] bg-[#F1ECE3]">
                                        <img
                                            src="{{ $store->displayBannerUrl() }}"
                                            alt="{{ $store->name }}"
                                            loading="lazy"
                                            class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]"
                                        >
                                    </a>

                                    <div class="mt-4">
                                        <div class="flex items-baseline justify-between gap-2">
                                            <h2 class="font-serif text-xl font-medium text-[#1C1B18] transition-colors group-hover:text-[#2B3E2F]">
                                                <a href="{{ route('customer.catalog.index', ['tenant' => $store->slug]) }}">
                                                    {{ $store->name }}
                                                </a>
                                            </h2>
                                            <div class="flex shrink-0 items-center gap-2 text-xs tabular-nums text-[#66625A]">
                                                @if (($store->reviews_count ?? 0) > 0)
                                                    <span class="font-medium text-[#9A4A28]">&#9733; {{ number_format((float) $store->reviews_avg_rating, 1) }} ({{ $store->reviews_count }})</span>
                                                @else
                                                    <span class="text-[#9D968A]">&#9733; Baru</span>
                                                @endif
                                                <span>{{ $store->products_count }} alat</span>
                                            </div>
                                        </div>

                                        <p class="mt-1 line-clamp-1 text-sm text-[#66625A]">
                                            {{ $cityText }} &middot; {{ $addressText }}
                                        </p>

                                        @if ($productNames !== '')
                                            <p class="mt-2 truncate text-xs text-[#9D968A]">
                                                {{ $productNames }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                <div class="mt-4 flex items-center justify-between border-t border-[#E4DDD2] pt-3 text-xs">
                                    <button
                                        type="button"
                                        wire:click="openStoreModal({{ $store->id }})"
                                        class="cursor-pointer text-[#66625A] transition-colors hover:text-[#1C1B18]"
                                    >
                                        Lihat ringkasan
                                    </button>
                                    <a
                                        href="{{ route('customer.catalog.index', ['tenant' => $store->slug]) }}"
                                        class="font-medium text-[#2B3E2F] hover:underline"
                                    >
                                        Buka katalog &rarr;
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <div class="border border-[#E4DDD2] bg-[#FAF8F4] p-12 text-center">
                        <h3 class="font-serif text-xl font-medium text-[#1C1B18]">Toko tidak ditemukan</h3>
                        <p class="mx-auto mt-2 max-w-md text-sm text-[#66625A]">
                            Coba ubah kata kunci pencarian atau reset filter untuk melihat seluruh toko yang aktif.
                        </p>
                        <button
                            type="button"
                            wire:click="resetAllFilters"
                            class="mt-6 cursor-pointer rounded-[4px] bg-[#2B3E2F] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#1F2E22]"
                        >
                            Reset filter
                        </button>
                    </div>
                @endif
            </div>
        </section>

        {{-- Modal Ringkasan Toko Rental --}}
        @if ($selectedStore)
            <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#1C1B18]/50 p-4 backdrop-blur-xs">
                <div class="flex max-h-[90vh] w-full max-w-xl flex-col rounded-[4px] border border-[#E4DDD2] bg-white shadow-xl">
                    <div class="flex items-start justify-between border-b border-[#E4DDD2] bg-[#FAF8F4] px-6 py-5">
                        <div>
                            <h3 class="font-serif text-2xl font-medium text-[#1C1B18]">{{ $selectedStore->name }}</h3>
                            <p class="mt-1 text-sm text-[#66625A]">
                                {{ $hasAddressColumn && filled($selectedStore->address) ? $selectedStore->address : 'Toko aktif siap melayani penyewaan' }}
                            </p>
                        </div>
                        <button
                            type="button"
                            wire:click="closeStoreModal"
                            class="cursor-pointer text-sm text-[#66625A] hover:text-[#1C1B18]"
                        >
                            Tutup
                        </button>
                    </div>

                    <div class="divide-y divide-[#E4DDD2] overflow-y-auto px-6 py-3">
                        @forelse ($selectedStore->products as $product)
                            @php
                                $price = $product->rental_price_per_day ?? $product->price_per_day ?? $product->rental_price ?? $product->price ?? 0;
                            @endphp
                            <div class="flex items-center justify-between py-3.5">
                                <p class="text-sm font-medium text-[#1C1B18]">{{ $product->name }}</p>
                                <p class="text-sm font-medium tabular-nums text-[#2B3E2F]">
                                    Rp {{ number_format((float) $price, 0, ',', '.') }} <span class="font-normal text-[#66625A]">/ hari</span>
                                </p>
                            </div>
                        @empty
                            <p class="py-6 text-center text-sm text-[#66625A]">
                                Belum ada perlengkapan yang ditampilkan.
                            </p>
                        @endforelse
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-[#E4DDD2] bg-[#FAF8F4] px-6 py-4">
                        <button
                            type="button"
                            wire:click="closeStoreModal"
                            class="cursor-pointer rounded-[4px] border border-[#D4CBBD] bg-white px-4 py-2 text-sm text-[#1C1B18] hover:border-[#1C1B18]"
                        >
                            Batal
                        </button>
                        <a
                            href="{{ route('customer.catalog.index', ['tenant' => $selectedStore->slug]) }}"
                            class="rounded-[4px] bg-[#2B3E2F] px-5 py-2 text-sm font-medium text-white hover:bg-[#1F2E22]"
                        >
                            Buka katalog lengkap &rarr;
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
