<div>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        if (window.tailwind) {
            tailwind.config = {
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['Inter', 'sans-serif'],
                            display: ['Plus Jakarta Sans', 'sans-serif'],
                        }
                    }
                }
            };
        }
    </script>

    <div class="bg-[#F6F3EB] text-slate-800 font-sans antialiased selection:bg-[#214635] selection:text-white min-h-screen flex flex-col">
        <!-- Navbar -->
        <header class="bg-white sticky top-0 z-40 border-b border-stone-200/60 shadow-xs">
            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
                <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-xl bg-[#214635] flex items-center justify-center text-white shadow-sm group-hover:bg-[#183528] transition-colors">
                        <svg class="w-6 h-6" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16 5L3 26H29L16 5Z" fill="#78907A"/>
                            <path d="M16 14L9 26H23L16 14Z" fill="#FFFFFF"/>
                        </svg>
                    </div>
                    <div>
                        <span class="font-display font-bold text-xl tracking-tight text-[#214635] block leading-none">NusaCamp</span>
                        <span class="text-[11px] font-medium text-[#78907A] tracking-wide uppercase">Outdoor Rental Hub</span>
                    </div>
                </a>

                <nav class="hidden md:flex items-center gap-8">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-slate-500 hover:text-[#214635] transition-colors">Beranda</a>
                    <a href="#daftar-toko" class="text-sm font-semibold text-[#214635] relative py-1 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-[#214635] after:rounded-full">Temukan Toko</a>
                    @if (\Illuminate\Support\Facades\Route::has('customer.catalog.all'))
                        <a href="{{ route('customer.catalog.all') }}" class="text-sm font-medium text-slate-500 hover:text-[#214635] transition-colors">Katalog Alat</a>
                    @endif
                    <button type="button" wire:click="toggleHowModal(true)" class="text-sm font-medium text-slate-500 hover:text-[#214635] transition-colors cursor-pointer">Cara Sewa</button>
                </nav>

                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#E7EDE7] hover:bg-[#d8e3d8] text-[#214635] font-semibold text-sm transition-all">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            <span>Dashboard</span>
                        </a>
                    @else
                        @if (\Illuminate\Support\Facades\Route::has('register'))
                            <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium text-[#214635] hover:bg-[#E7EDE7]/60 transition-colors">
                                Daftar
                            </a>
                        @endif
                        @if (\Illuminate\Support\Facades\Route::has('login'))
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#E7EDE7] hover:bg-[#d8e3d8] text-[#214635] font-semibold text-sm transition-all">
                                <i data-lucide="user" class="w-4 h-4"></i>
                                <span>Masuk</span>
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </header>

        <!-- Main -->
        <main class="flex-grow max-w-[1280px] w-full mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-12 pb-20">
            <!-- Hero -->
            <section class="relative bg-[#214635] rounded-2xl p-6 sm:p-10 lg:p-12 overflow-hidden shadow-md mb-8">
                <div class="relative z-10 max-w-2xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-[#E7EDE7] text-xs font-medium mb-4">
                        <i data-lucide="compass" class="w-3.5 h-3.5 text-[#9cb89e]"></i>
                        <span>Jaringan Rental Alat Gunung & Camping Terpercaya</span>
                    </div>

                    <h1 class="font-display text-2xl sm:text-3xl lg:text-4xl font-bold text-white tracking-tight leading-tight mb-3">
                        Temukan Toko Rental Outdoor Terdekat
                    </h1>

                    <p class="text-[#E7EDE7]/85 text-sm sm:text-base mb-7 leading-relaxed max-w-xl">
                        Sewa tenda, carrier, sepatu gunung, dan perlengkapan kemah berkualitas dari mitra basecamp aktif yang siap melayani perjalananmu.
                    </p>

                    <div class="bg-white p-2 rounded-2xl shadow-lg flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
                        <div class="flex-1 flex items-center gap-3 px-3 py-2">
                            <i data-lucide="search" class="w-5 h-5 text-[#78907A] shrink-0"></i>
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
                            class="bg-[#214635] hover:bg-[#183528] text-white font-semibold text-sm px-6 py-3 rounded-xl transition-all flex items-center justify-center gap-2 shrink-0 cursor-pointer"
                        >
                            <span>Cari Toko</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <div class="hidden md:block absolute right-6 lg:right-14 bottom-0 pointer-events-none select-none opacity-95">
                    <svg width="310" height="215" viewBox="0 0 310 215" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <polygon points="75,215 145,105 215,215" fill="#2D5C46" opacity="0.65"/>
                        <polygon points="110,215 205,48 300,215" fill="#78907A"/>
                        <polygon points="205,48 242,215 300,215" fill="#677F69"/>
                    </svg>
                </div>
            </section>

            <!-- Filter & Daftar Toko -->
            <section id="daftar-toko" class="mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-5">
                    <div>
                        <h2 class="font-display text-xl sm:text-2xl font-bold text-[#214635]">
                            Daftar Mitra Toko Outdoor
                        </h2>
                        <p class="text-sm text-slate-600 mt-0.5">
                            Menampilkan <span class="font-bold text-[#214635]">{{ $stores->count() }}</span> mitra penyewaan aktif
                        </p>
                    </div>

                    <div class="relative self-start sm:self-auto">
                        <select
                            wire:model.live="sortBy"
                            aria-label="Urutkan Toko"
                            class="appearance-none bg-[#214635] hover:bg-[#183528] text-white text-sm font-medium pl-4 pr-10 py-2.5 rounded-xl cursor-pointer focus:outline-none transition-colors shadow-xs"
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
                        class="px-4 py-2 rounded-xl text-sm transition-all whitespace-nowrap cursor-pointer {{ $city === 'Semua' ? 'bg-[#214635] text-white font-semibold shadow-xs' : 'bg-[#E7EDE7] text-[#214635] hover:bg-[#d8e3d8] font-medium' }}"
                    >
                        Semua Kota
                    </button>

                    @foreach ($cities as $cityOption)
                        <button
                            type="button"
                            wire:click="selectCity('{{ $cityOption }}')"
                            class="px-4 py-2 rounded-xl text-sm transition-all whitespace-nowrap cursor-pointer {{ $city === $cityOption ? 'bg-[#214635] text-white font-semibold shadow-xs' : 'bg-[#E7EDE7] text-[#214635] hover:bg-[#d8e3d8] font-medium' }}"
                        >
                            {{ $cityOption }}
                        </button>
                    @endforeach

                    @if ($hasIsOpenColumn)
                        <span class="h-5 w-px bg-stone-300 mx-1 shrink-0"></span>
                        <button
                            type="button"
                            wire:click="toggleOpenOnly"
                            class="px-4 py-2 rounded-xl text-sm font-medium transition-all whitespace-nowrap cursor-pointer flex items-center gap-2 {{ $openOnly ? 'bg-[#214635] border-[#214635] text-white' : 'bg-white border border-stone-200 text-slate-600 hover:border-[#214635]' }}"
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
                                <div class="relative w-full h-44 rounded-xl bg-[#E7EDE7] overflow-hidden flex items-end justify-center mb-4">
                                    <div class="absolute top-3 left-3 right-3 flex items-center justify-between z-10">
                                        @if ($isOpen)
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold bg-white/95 text-[#214635] shadow-xs">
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
                                            class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-white/95 text-[#214635] hover:bg-white shadow-xs cursor-pointer"
                                        >
                                            <span>Pratinjau</span>
                                        </button>
                                    </div>

                                    <svg class="w-4/5 h-32 mb-4 transform group-hover:scale-105 transition-transform duration-300" viewBox="0 0 240 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <polygon points="10,115 120,18 230,115" fill="#78907A"/>
                                        <polygon points="86,115 120,52 154,115" fill="#214635"/>
                                    </svg>
                                </div>

                                <div class="px-1">
                                    <h3 class="font-display font-bold text-lg text-[#214635] group-hover:text-[#183528] transition-colors line-clamp-1 mb-1">
                                        {{ $store->name }}
                                    </h3>

                                    <p class="text-xs sm:text-sm text-slate-500 flex items-start gap-1.5 mb-3 line-clamp-1">
                                        <i data-lucide="map-pin" class="w-4 h-4 text-[#78907A] shrink-0 mt-0.5"></i>
                                        <span>{{ $cityText }} • {{ $addressText }}</span>
                                    </p>

                                    <div class="pt-3 pb-4 border-t border-stone-100 flex items-center justify-between text-xs text-slate-600 gap-2">
                                        <span class="font-semibold text-[#214635] bg-[#E7EDE7]/70 px-2.5 py-1 rounded-lg shrink-0">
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
                                class="w-full py-3 px-4 rounded-xl bg-[#214635] hover:bg-[#183528] text-white font-semibold text-sm transition-all flex items-center justify-center gap-2 shadow-xs"
                            >
                                <span>Lihat Katalog Toko</span>
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        </article>
                    @endforeach
                </section>
            @else
                <div class="bg-white rounded-2xl p-12 text-center border border-stone-200/60 shadow-xs">
                    <h3 class="font-display text-lg font-bold text-[#214635] mb-1">Toko Tidak Ditemukan</h3>
                    <p class="text-sm text-slate-500 max-w-md mx-auto mb-6">
                        Maaf, kami tidak menemukan toko outdoor yang sesuai dengan kata kunci atau filter yang Anda pilih.
                    </p>
                    <button type="button" wire:click="resetAllFilters" class="px-5 py-2.5 rounded-xl bg-[#214635] text-white text-sm font-semibold hover:bg-[#183528] transition-colors cursor-pointer">
                        Reset Semua Filter
                    </button>
                </div>
            @endif
        </main>

        <!-- Modal Pratinjau Toko -->
        @if ($selectedStore)
            <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
                <div class="bg-white rounded-2xl max-w-2xl w-full max-h-[90vh] overflow-hidden shadow-2xl flex flex-col">
                    <div class="relative bg-[#E7EDE7] px-6 py-6 flex items-center justify-between border-b border-stone-200/60">
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 inline-block mb-1">
                                Mitra Aktif
                            </span>
                            <h3 class="font-display text-xl font-bold text-[#214635]">{{ $selectedStore->name }}</h3>
                            <p class="text-xs sm:text-sm text-slate-600 mt-0.5">
                                {{ $hasAddressColumn && filled($selectedStore->address) ? $selectedStore->address : 'Siap melayani pemesanan online' }}
                            </p>
                        </div>
                        <button type="button" wire:click="closeStoreModal" class="p-2 rounded-xl bg-white/80 hover:bg-white text-slate-600 hover:text-[#214635] transition-colors cursor-pointer">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>

                    <div class="p-6 overflow-y-auto space-y-6">
                        <div class="grid grid-cols-2 gap-3 text-center">
                            <div class="bg-[#F6F3EB] p-3 rounded-xl">
                                <span class="block text-xs text-slate-500">Total Katalog</span>
                                <span class="font-display font-bold text-[#214635] text-base">{{ $selectedStore->products_count }} Alat</span>
                            </div>
                            <div class="bg-[#F6F3EB] p-3 rounded-xl">
                                <span class="block text-xs text-slate-500">Jam Operasional</span>
                                <span class="font-display font-bold text-[#214635] text-sm sm:text-base">
                                    {{ $hasOpenHoursColumn && filled($selectedStore->open_hours) ? $selectedStore->open_hours : '08:00 - 21:00' }}
                                </span>
                            </div>
                        </div>

                        <div class="space-y-2.5">
                            @forelse ($selectedStore->products as $product)
                                @php
                                    $price = $product->price_per_day ?? $product->rental_price ?? $product->price ?? 0;
                                @endphp
                                <div class="flex items-center justify-between p-3.5 rounded-xl border border-stone-200/80 bg-white">
                                    <div>
                                        <p class="font-semibold text-sm text-slate-800">{{ $product->name }}</p>
                                        <span class="text-xs text-emerald-700 font-medium">Siap disewa</span>
                                    </div>
                                    <div class="text-right shrink-0 ml-3">
                                        <span class="font-display font-bold text-sm text-[#214635] block">
                                            Rp {{ number_format((float) $price, 0, ',', '.') }}
                                        </span>
                                        <span class="text-[11px] text-slate-400">/ hari</span>
                                    </div>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500 bg-[#F6F3EB] p-4 rounded-xl text-center">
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
                                class="flex-1 sm:flex-initial px-6 py-2.5 rounded-xl bg-[#214635] hover:bg-[#183528] text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2"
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
                        <h3 class="font-display text-lg font-bold text-[#214635]">Cara Sewa Alat di NusaCamp</h3>
                        <button type="button" wire:click="toggleHowModal(false)" class="p-1.5 rounded-xl hover:bg-stone-100 text-slate-500 cursor-pointer">
                            <i data-lucide="x" class="w-5 h-5"></i>
                        </button>
                    </div>
                    <div class="space-y-4 text-sm text-slate-600 mb-6">
                        <div class="flex gap-3.5">
                            <span class="w-7 h-7 rounded-lg bg-[#E7EDE7] text-[#214635] font-bold flex items-center justify-center shrink-0">1</span>
                            <div>
                                <p class="font-semibold text-slate-800">Pilih Toko Outdoor Terdekat</p>
                                <p class="text-xs mt-0.5">Cari mitra basecamp yang dekat dengan rumah atau jalur pendakian tujuan Anda.</p>
                            </div>
                        </div>
                        <div class="flex gap-3.5">
                            <span class="w-7 h-7 rounded-lg bg-[#E7EDE7] text-[#214635] font-bold flex items-center justify-center shrink-0">2</span>
                            <div>
                                <p class="font-semibold text-slate-800">Tentukan Tanggal & Daftar Alat</p>
                                <p class="text-xs mt-0.5">Cek stok tenda, carrier, atau sepatu gunung dan pilih durasi penyewaan.</p>
                            </div>
                        </div>
                        <div class="flex gap-3.5">
                            <span class="w-7 h-7 rounded-lg bg-[#E7EDE7] text-[#214635] font-bold flex items-center justify-center shrink-0">3</span>
                            <div>
                                <p class="font-semibold text-slate-800">Ambil di Toko & Mulai Perjalanan</p>
                                <p class="text-xs mt-0.5">Tunjukkan kode booking & identitas saat pengambilan perlengkapan di basecamp.</p>
                            </div>
                        </div>
                    </div>
                    <button type="button" wire:click="toggleHowModal(false)" class="w-full py-2.5 rounded-xl bg-[#214635] text-white font-semibold text-sm hover:bg-[#183528] transition-colors cursor-pointer">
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