<div>
    <script src="https://unpkg.com/lucide@latest"></script>

    <div class="bg-[#F5F1E8] text-[#18231D] font-sans antialiased min-h-screen flex flex-col">
        <!-- Main -->
        <main class="flex-grow max-w-[1280px] w-full mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-12 pb-20">
            <!-- Hero -->
            <section class="relative bg-[#1F4D3A] rounded-2xl p-6 sm:p-10 lg:p-12 overflow-hidden shadow-md mb-8">
                <div class="relative z-10 max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-[#E7EFE7] text-xs font-medium mb-4">
                        <i data-lucide="compass" class="w-3.5 h-3.5 text-[#9cb89e]"></i>
                        <span>Jaringan Rental Alat Gunung & Camping Terpercaya</span>
                    </div>

                    <h1 class="font-display text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-tight leading-tight mb-3">
                        Temukan Toko Rental Outdoor Terdekat
                    </h1>

                    <p class="text-[#E7EFE7]/85 text-sm sm:text-base mb-7 leading-relaxed max-w-xl">
                        Sewa tenda, carrier, sepatu gunung, dan perlengkapan kemah berkualitas dari mitra basecamp aktif yang siap melayani perjalananmu.
                    </p>

                    <div class="bg-white p-2 rounded-2xl shadow-lg flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <div class="flex-1 flex items-center gap-3 px-3 py-2">
                            <i data-lucide="search" class="w-5 h-5 text-[#79967C] shrink-0"></i>
                            <input
                                type="text"
                                wire:model.live.debounce.300ms="search"
                                placeholder="Cari nama toko, kota, atau nama alat..."
                                class="w-full text-sm text-slate-800 placeholder-slate-400 focus:outline-none bg-transparent"
                            >
                            @if ($search !== '')
                                <button type="button" wire:click="clearSearch" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">
                                    <i data-lucide="x" class="w-4 h-4"></i>
                                </button>
                            @endif
                        </div>
                        <button
                            type="button"
                            wire:click="$refresh"
                            class="bg-[#1F4D3A] hover:bg-[#173b2c] text-white font-semibold text-sm px-6 py-3 rounded-xl transition-all flex items-center justify-center gap-2 shrink-0 cursor-pointer"
                        >
                            <span>Cari Toko</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="hidden md:block absolute right-6 lg:right-14 bottom-0 pointer-events-none select-none opacity-95">
                    <svg width="310" height="215" viewBox="0 0 310 215" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <polygon points="75,215 145,105 215,215" fill="#2D5C46" opacity="0.65"/>
                        <polygon points="110,215 205,48 300,215" fill="#79967C"/>
                        <polygon points="205,48 242,215 300,215" fill="#677F69"/>
                    </svg>
                </div>
            </section>

            <!-- Filter & Daftar Toko -->
            <section id="daftar-toko" class="mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                    <div>
                        <h2 class="font-display text-xl sm:text-2xl font-bold text-[#1F4D3A]">
                            Daftar Mitra Toko Outdoor
                        </h2>
                        <p class="text-sm text-slate-600 mt-0.5">
                            Menampilkan <span class="font-bold text-[#1F4D3A]">{{ $stores->count() }}</span> mitra penyewaan aktif
                        </p>
                    </div>

                    <div class="relative self-start sm:self-auto">
                        <select
                            wire:model.live="sortBy"
                            aria-label="Urutkan Toko"
                            class="appearance-none bg-[#1F4D3A] hover:bg-[#173b2c] text-white text-sm font-medium pl-4 pr-10 py-2.5 rounded-xl cursor-pointer focus:outline-none transition-colors shadow-xs"
                        >
                            <option value="recommended">Urutkan: Terbaru</option>
                            <option value="items">Alat Terbanyak</option>
                            <option value="name">Nama Toko (A-Z)</option>
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-white absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 overflow-x-auto pb-2">
                    <button
                        type="button"
                        wire:click="selectCity('Semua')"
                        class="px-4 py-2 rounded-xl text-sm transition-all whitespace-nowrap cursor-pointer {{ $city === 'Semua' ? 'bg-[#1F4D3A] text-white font-semibold shadow-xs' : 'bg-[#E7EFE7] text-[#1F4D3A] hover:bg-[#d8e3d8] font-medium' }}"
                    >
                        Semua Kota
                    </button>

                    @foreach ($cities as $cityOption)
                        <button
                            type="button"
                            wire:click="selectCity('{{ $cityOption }}')"
                            class="px-4 py-2 rounded-xl text-sm transition-all whitespace-nowrap cursor-pointer {{ $city === $cityOption ? 'bg-[#1F4D3A] text-white font-semibold shadow-xs' : 'bg-[#E7EFE7] text-[#1F4D3A] hover:bg-[#d8e3d8] font-medium' }}"
                        >
                            {{ $cityOption }}
                        </button>
                    @endforeach

                    @if ($hasIsOpenColumn)
                        <span class="h-5 w-px bg-stone-300 mx-1 shrink-0"></span>
                        <button
                            type="button"
                            wire:click="toggleOpenOnly"
                            class="px-4 py-2 rounded-xl text-sm font-medium transition-all whitespace-nowrap cursor-pointer flex items-center gap-2 {{ $openOnly ? 'bg-[#1F4D3A] border-[#1F4D3A] text-white' : 'bg-white border border-stone-200 text-slate-600 hover:border-[#1F4D3A]' }}"
                        >
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Buka Sekarang</span>
                        </button>
                    @endif
                </div>
            </section>

            <!-- Grid Kartu Toko -->
            @if ($stores->isNotEmpty())
                <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($stores as $store)
                        @php
                            $isOpen = $hasIsOpenColumn ? (bool) $store->is_open : true;
                            $cityText = $hasCityColumn && filled($store->city) ? $store->city : 'Mitra Terverifikasi';
                            $addressText = $hasAddressColumn && filled($store->address) ? $store->address : 'Katalog online tersedia';
                            $productNames = $store->products->pluck('name')->take(3)->implode(', ');
                        @endphp

                        <article wire:key="store-{{ $store->id }}" class="bg-white rounded-2xl p-4 sm:p-5 shadow-xs hover:shadow-md border border-stone-200/50 transition-all duration-200 flex flex-col justify-between group">
                            <div>
                                <div class="relative w-full h-44 rounded-xl bg-[#E7EFE7] overflow-hidden flex items-end justify-center mb-4">
                                    <div class="absolute top-3 left-3 right-3 flex items-center justify-between z-10">
                                        @if ($isOpen)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-white/95 text-[#1F4D3A] shadow-xs">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-white/90 text-slate-500 shadow-xs">
                                                <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Tutup
                                            </span>
                                        @endif

                                        <button
                                            type="button"
                                            wire:click="openStoreModal({{ $store->id }})"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-white/95 text-[#1F4D3A] hover:bg-white shadow-xs cursor-pointer"
                                        >
                                            <span>Pratinjau</span>
                                        </button>
                                    </div>

                                    <svg class="w-4/5 h-32 mb-4 transform group-hover:scale-105 transition-transform duration-300" viewBox="0 0 240 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <polygon points="10,115 120,18 230,115" fill="#79967C"/>
                                        <polygon points="86,115 120,52 154,115" fill="#1F4D3A"/>
                                    </svg>
                                </div>

                                <div class="px-1">
                                    <h3 class="font-display font-bold text-lg text-[#1F4D3A] group-hover:text-[#173b2c] transition-colors line-clamp-1 mb-1">
                                        {{ $store->name }}
                                    </h3>

                                    <p class="text-xs sm:text-sm text-slate-500 flex items-start gap-1.5 mb-3 line-clamp-1">
                                        <i data-lucide="map-pin" class="w-4 h-4 text-[#79967C] shrink-0 mt-0.5"></i>
                                        <span>{{ $cityText }} • {{ $addressText }}</span>
                                    </p>

                                    <div class="pt-3 pb-4 border-t border-stone-100 flex items-center justify-between text-xs text-slate-600 gap-2">
                                        <span class="font-semibold text-[#1F4D3A] bg-[#E7EFE7]/70 px-2.5 py-1 rounded-lg shrink-0">
                                            {{ $store->products_count }} Alat Tersedia
                                        </span>
                                        <span class="text-slate-500 truncate">
                                            {{ $productNames !== '' ? $productNames : 'Perlengkapan Outdoor' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <a
                                href="{{ route('customer.catalog.index', ['tenant' => $store->slug]) }}"
                                class="w-full py-3 px-4 rounded-xl bg-[#1F4D3A] hover:bg-[#173b2c] text-white font-semibold text-sm transition-all flex items-center justify-center gap-2 shadow-xs"
                            >
                                <span>Lihat Katalog Toko</span>
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        </article>
                    @endforeach
                </section>
            @else
                <div class="bg-white rounded-2xl p-12 text-center border border-stone-200/60 shadow-xs">
                    <h3 class="font-display text-lg font-bold text-[#1F4D3A] mb-1">Toko Tidak Ditemukan</h3>
                    <p class="text-sm text-slate-500 max-w-md mx-auto mb-6">
                        Maaf, kami tidak menemukan toko outdoor yang sesuai dengan kata kunci atau filter yang Anda pilih.
                    </p>
                    <button type="button" wire:click="resetAllFilters" class="px-5 py-2.5 rounded-xl bg-[#1F4D3A] text-white text-sm font-semibold hover:bg-[#173b2c] transition-colors cursor-pointer">
                        Reset Semua Filter
                    </button>
                </div>
            @endif
        </main>

        <!-- Modal Pratinjau Toko -->
        @if ($selectedStore)
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
                <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-hidden shadow-2xl flex flex-col">
                    <div class="relative bg-[#E7EFE7] px-6 py-6 flex items-center justify-between border-b border-stone-200/60">
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 inline-block mb-1">
                                Mitra Aktif
                            </span>
                            <h3 class="font-display text-xl font-bold text-[#1F4D3A]">{{ $selectedStore->name }}</h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">
                                {{ $hasAddressColumn && filled($selectedStore->address) ? $selectedStore->address : 'Siap melayani pemesanan online' }}
                            </p>
                        </div>
                        <button type="button" wire:click="closeStoreModal" class="p-2 rounded-xl bg-white/80 hover:bg-white text-slate-600 hover:text-[#1F4D3A] transition-colors cursor-pointer">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <div class="p-6 overflow-y-auto space-y-6">
                        <div class="grid grid-cols-2 gap-3 text-center">
                            <div class="bg-[#F5F1E8] p-3 rounded-xl">
                                <span class="block text-xs text-slate-500">Total Katalog</span>
                                <span class="font-display font-bold text-[#1F4D3A] text-base">{{ $selectedStore->products_count }} Alat</span>
                            </div>
                            <div class="bg-[#F5F1E8] p-3 rounded-xl">
                                <span class="block text-xs text-slate-500">Jam Operasional</span>
                                <span class="font-display font-bold text-[#1F4D3A] text-sm sm:text-base">
                                    @if (is_array($selectedStore->operational_hours) && ! empty($selectedStore->operational_hours['open']))
                                        {{ $selectedStore->operational_hours['open'] }} - {{ $selectedStore->operational_hours['close'] ?? '21:00' }}
                                    @elseif ($hasOpenHoursColumn && filled($selectedStore->open_hours))
                                        {{ $selectedStore->open_hours }}
                                    @else
                                        08:00 - 21:00
                                    @endif
                                </span>
                            </div>
                        </div>

                        <div class="space-y-2.5">
                            @forelse ($selectedStore->products as $product)
                                @php
                                    $price = $product->rental_price_per_day ?? $product->price_per_day ?? $product->rental_price ?? $product->price ?? 0;
                                @endphp
                                <div class="flex items-center justify-between p-3.5 rounded-xl border border-stone-200/80 bg-white">
                                    <div>
                                        <p class="font-semibold text-sm text-slate-800">{{ $product->name }}</p>
                                        <span class="text-xs text-emerald-700 font-medium">Siap disewa</span>
                                    </div>
                                    <div class="text-right shrink-0 ml-3">
                                        <span class="font-display font-bold text-sm text-[#1F4D3A] block">
                                            Rp {{ number_format((float) $price, 0, ',', '.') }}
                                        </span>
                                        <span class="text-[11px] text-slate-400">/ hari</span>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500 bg-[#F5F1E8] p-4 rounded-xl text-center">
                                    Belum ada produk yang ditampilkan pada pratinjau toko ini.
                                </p>
                            @endforelse
                        </div>
                    </div>

                    <div class="p-4 sm:px-6 bg-stone-50 border-t border-stone-200/70 flex flex-col sm:flex-row items-center justify-between gap-3">
                        <p class="text-xs text-slate-500 text-center sm:text-left">
                            Lihat seluruh stok & pilih tanggal sewa di halaman katalog toko.
                        </p>
                        <div class="flex items-center gap-2.5 w-full sm:w-auto">
                            <button type="button" wire:click="closeStoreModal" class="flex-1 sm:flex-initial px-4 py-2.5 rounded-xl border border-stone-300 text-slate-700 font-medium text-sm hover:bg-stone-100 transition-colors cursor-pointer">
                                Tutup
                            </button>
                            <a
                                href="{{ route('customer.catalog.index', ['tenant' => $selectedStore->slug]) }}"
                                class="flex-1 sm:flex-initial px-6 py-2.5 rounded-xl bg-[#1F4D3A] hover:bg-[#173b2c] text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2"
                            >
                                <span>Buka Katalog Lengkap</span>
                                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Modal Cara Sewa -->
        @if ($showHowModal)
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
                <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-display text-lg font-bold text-[#1F4D3A]">Cara Sewa Alat di RentalOutdoor</h3>
                        <button type="button" wire:click="toggleHowModal(false)" class="p-1.5 rounded-xl hover:bg-stone-100 text-slate-500 cursor-pointer">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                    <div class="space-y-4 text-sm text-slate-600 mb-6">
                        <div class="flex gap-3.5">
                            <span class="w-7 h-7 rounded-lg bg-[#E7EFE7] text-[#1F4D3A] font-bold flex items-center justify-center shrink-0">1</span>
                            <div>
                                <p class="font-semibold text-slate-800">Pilih Toko Outdoor Terdekat</p>
                                <p class="text-xs mt-0.5">Cari mitra basecamp yang dekat dengan rumah atau jalur pendakian tujuan Anda.</p>
                            </div>
                        </div>
                        <div class="flex gap-3.5">
                            <span class="w-7 h-7 rounded-lg bg-[#E7EFE7] text-[#1F4D3A] font-bold flex items-center justify-center shrink-0">2</span>
                            <div>
                                <p class="font-semibold text-slate-800">Tentukan Tanggal & Daftar Alat</p>
                                <p class="text-xs mt-0.5">Cek stok tenda, carrier, atau sepatu gunung dan pilih durasi penyewaan.</p>
                            </div>
                        </div>
                        <div class="flex gap-3.5">
                            <span class="w-7 h-7 rounded-lg bg-[#E7EFE7] text-[#1F4D3A] font-bold flex items-center justify-center shrink-0">3</span>
                            <div>
                                <p class="font-semibold text-slate-800">Ambil di Toko & Mulai Perjalanan</p>
                                <p class="text-xs mt-0.5">Tunjukkan kode booking & identitas saat pengambilan perlengkapan di basecamp.</p>
                            </div>
                        </div>
                    </div>
                    <button type="button" wire:click="toggleHowModal(false)" class="w-full py-2.5 rounded-xl bg-[#1F4D3A] text-white font-semibold text-sm hover:bg-[#173b2c] transition-colors cursor-pointer">
                        Mengerti
                    </button>
                </div>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('livewire:navigated', () => {
            if (window.lucide) lucide.createIcons();
        });
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
</div>