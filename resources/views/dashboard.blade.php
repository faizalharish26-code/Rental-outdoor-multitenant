<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda — NusaCamp Outdoor Rental Hub</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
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
    </script>
</head>
<body class="bg-[#F6F3EB] text-slate-800 font-sans antialiased selection:bg-[#214635] selection:text-white min-h-screen flex flex-col">
    <!-- ==========================================
         NAVBAR ATAS
         ========================================== -->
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
                <a href="{{ route('home') }}" class="text-sm font-semibold text-[#214635] relative py-1 after:content-[''] after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-[#214635] after:rounded-full">Beranda</a>
                @if (\Illuminate\Support\Facades\Route::has('stores.index'))
                    <a href="{{ route('stores.index') }}" class="text-sm font-medium text-slate-500 hover:text-[#214635] transition-colors">Temukan Toko</a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('customer.catalog.all'))
                    <a href="{{ route('customer.catalog.all') }}" class="text-sm font-medium text-slate-500 hover:text-[#214635] transition-colors">Katalog Alat</a>
                @endif
                <a href="#cara-sewa" class="text-sm font-medium text-slate-500 hover:text-[#214635] transition-colors">Cara Sewa</a>
            </nav>

            @php
                $managedTenant = auth()->check()
                    ? auth()->user()->tenantStaff()->where('is_active', true)->with('tenant')->first()?->tenant
                    : null;
            @endphp

            <div class="flex flex-wrap items-center gap-2">
                @auth
                    <a href="{{ route('customer.orders.index') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#E7EDE7] hover:bg-[#d8e3d8] text-[#214635] font-semibold text-xs sm:text-sm transition-all">
                        <span>Pesanan Saya</span>
                    </a>
                    @if ($managedTenant)
                        <a href="{{ route('tenant.dashboard', $managedTenant) }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#214635] hover:bg-[#183528] text-white font-semibold text-xs sm:text-sm transition-all">
                            <span>Admin Toko</span>
                        </a>
                    @endif
                    @if (auth()->user()->isPlatformAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-amber-100 hover:bg-amber-200 text-amber-900 font-semibold text-xs sm:text-sm transition-all">
                            <span>Super Admin</span>
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl border border-stone-300 hover:bg-stone-100 text-slate-700 font-semibold text-xs sm:text-sm transition-all cursor-pointer">
                            Keluar
                        </button>
                    </form>
                @else
                    @if (\Illuminate\Support\Facades\Route::has('login'))
                        <a href="{{ route('login') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#E7EDE7] hover:bg-[#d8e3d8] text-[#214635] font-semibold text-sm transition-all">
                            <i data-lucide="user" class="w-4 h-4"></i>
                            <span>Daftar / Login</span>
                        </a>
                    @elseif (\Illuminate\Support\Facades\Route::has('register'))
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#E7EDE7] hover:bg-[#d8e3d8] text-[#214635] font-semibold text-sm transition-all">
                            <i data-lucide="user" class="w-4 h-4"></i>
                            <span>Daftar / Login</span>
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    @auth
        <div class="bg-[#E7EDE7]/70 border-b border-stone-200/80">
            <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 py-3 flex flex-wrap items-center justify-between gap-3 text-sm">
                <p class="text-[#214635] font-medium">
                    Halo, <span class="font-bold">{{ auth()->user()->name }}</span>
                </p>
                <div class="flex flex-wrap items-center gap-2 text-xs sm:text-sm">
                    <a href="{{ route('checkout') }}" class="rounded-lg bg-white border border-stone-200 px-3 py-1.5 font-semibold text-[#214635] hover:bg-stone-50">
                        Checkout Sewa
                    </a>
                    <a href="{{ route('customer.orders.index') }}" class="rounded-lg bg-white border border-stone-200 px-3 py-1.5 font-semibold text-[#214635] hover:bg-stone-50">
                        Pesanan Saya
                    </a>
                    @if ($managedTenant)
                        <a href="{{ route('tenant.dashboard', $managedTenant) }}" class="rounded-lg bg-white border border-stone-200 px-3 py-1.5 font-semibold text-[#214635] hover:bg-stone-50">
                            Kelola {{ $managedTenant->name }}
                        </a>
                    @endif
                    @if (auth()->user()->isPlatformAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="rounded-lg bg-white border border-stone-200 px-3 py-1.5 font-semibold text-[#214635] hover:bg-stone-50">
                            Panel Super Admin
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="rounded-lg bg-white border border-stone-200 px-3 py-1.5 font-medium text-slate-600 hover:bg-stone-50">
                        Pengaturan Akun
                    </a>
                </div>
            </div>
        </div>
    @endauth

    <!-- ==========================================
         MAIN BERANDA
         ========================================== -->
    <main class="flex-grow max-w-[1280px] w-full mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-12 pb-20 space-y-14">
        <!-- 1. HERO UTAMA -->
        <section class="relative bg-[#214635] rounded-2xl p-6 sm:p-10 lg:p-14 overflow-hidden shadow-md">
            <div class="relative z-10 max-w-2xl">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-[#E7EDE7] text-xs font-medium mb-4">
                    <i data-lucide="mountain" class="w-3.5 h-3.5 text-[#9cb89e]"></i>
                    <span>Siap Naik Gunung & Camping Tanpa Ribet</span>
                </div>

                <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-bold text-white tracking-tight leading-tight mb-4">
                    Sewa Perlengkapan Outdoor dari Mitra Terdekat
                </h1>

                <p class="text-[#E7EDE7]/85 text-sm sm:text-base mb-8 leading-relaxed max-w-xl">
                    Temukan basecamp penyewaan tenda, carrier, sleeping bag, hingga perlengkapan masak gunung dalam satu platform multi-tenant yang praktis.
                </p>

                <div class="flex flex-wrap items-center gap-3">
                    @if (\Illuminate\Support\Facades\Route::has('stores.index'))
                        <a href="{{ route('stores.index') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-white text-[#214635] hover:bg-[#E7EDE7] font-semibold text-sm transition-all shadow-sm">
                            <i data-lucide="store" class="w-4 h-4"></i>
                            <span>Temukan Toko</span>
                        </a>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has('customer.catalog.all'))
                        <a href="{{ route('customer.catalog.all') }}" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-[#2D5C46] hover:bg-[#183528] text-white border border-white/15 font-semibold text-sm transition-all">
                            <span>Jelajahi Katalog Alat</span>
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Ilustrasi Gunung & Tenda Geometris -->
            <div class="hidden md:block absolute right-6 lg:right-14 bottom-0 pointer-events-none select-none opacity-95">
                <svg width="310" height="215" viewBox="0 0 310 215" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <polygon points="75,215 145,105 215,215" fill="#2D5C46" opacity="0.65"/>
                    <polygon points="110,215 205,48 300,215" fill="#78907A"/>
                    <polygon points="205,48 242,215 300,215" fill="#677F69"/>
                </svg>
            </div>
        </section>

        <!-- 2. KATEGORI PERLENGKAPAN CEPAT -->
        <section>
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="font-display text-xl sm:text-2xl font-bold text-[#214635]">Kategori Alat Populer</h2>
                    <p class="text-sm text-slate-600 mt-0.5">Cari perlengkapan sesuai kebutuhan perjalananmu</p>
                </div>
                @if (\Illuminate\Support\Facades\Route::has('customer.catalog.all'))
                    <a href="{{ route('customer.catalog.all') }}" class="text-sm font-semibold text-[#214635] hover:underline flex items-center gap-1">
                        <span>Lihat semua</span>
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>

            @php
                $categories = [
                    ['label' => 'Tenda Camping', 'query' => 'tenda', 'icon' => 'tent'],
                    ['label' => 'Carrier & Tas', 'query' => 'carrier', 'icon' => 'backpack'],
                    ['label' => 'Sleeping Bag & Matras', 'query' => 'sleeping', 'icon' => 'bed-single'],
                    ['label' => 'Kompor & Cooking Set', 'query' => 'kompor', 'icon' => 'flame'],
                ];
            @endphp

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach ($categories as $cat)
                    @php
                        $catUrl = \Illuminate\Support\Facades\Route::has('customer.catalog.all')
                            ? route('customer.catalog.all', ['q' => $cat['query']])
                            : '#';
                    @endphp
                    <a href="{{ $catUrl }}" class="bg-white hover:bg-[#E7EDE7]/50 rounded-2xl p-5 border border-stone-200/60 shadow-xs transition-all flex items-center gap-4 group">
                        <div class="w-12 h-12 rounded-xl bg-[#E7EDE7] text-[#214635] flex items-center justify-center shrink-0 group-hover:bg-[#214635] group-hover:text-white transition-colors">
                            <i data-lucide="{{ $cat['icon'] }}" class="w-5 h-5"></i>
                        </div>
                        <div>
                            <h3 class="font-display font-bold text-sm sm:text-base text-[#214635]">{{ $cat['label'] }}</h3>
                            <span class="text-xs text-slate-500">Cek ketersediaan</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <!-- 3. MITRA TOKO PILIHAN -->
        <section>
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="font-display text-xl sm:text-2xl font-bold text-[#214635]">Mitra Toko Outdoor Aktif</h2>
                    <p class="text-sm text-slate-600 mt-0.5">Pilih toko untuk melihat katalog lengkap dan stok alatnya</p>
                </div>
                @if (\Illuminate\Support\Facades\Route::has('stores.index'))
                    <a href="{{ route('stores.index') }}" class="text-sm font-semibold text-[#214635] hover:underline flex items-center gap-1">
                        <span>Semua toko</span>
                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                    </a>
                @endif
            </div>

            @if (isset($featuredStores) && $featuredStores->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    @foreach ($featuredStores as $store)
                        <article class="bg-white rounded-2xl p-5 border border-stone-200/50 shadow-xs hover:shadow-md transition-all flex flex-col justify-between">
                            <div>
                                <div class="w-full h-36 rounded-xl bg-[#E7EDE7] flex items-end justify-center mb-4 overflow-hidden">
                                    <svg class="w-3/4 h-24 mb-3" viewBox="0 0 240 120" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <polygon points="10,115 120,18 230,115" fill="#78907A"/>
                                        <polygon points="86,115 120,52 154,115" fill="#214635"/>
                                    </svg>
                                </div>
                                <h3 class="font-display font-bold text-lg text-[#214635] mb-1">{{ $store->name }}</h3>
                                <p class="text-xs text-slate-500 mb-4">
                                    {{ $store->products_count ?? 0 }} alat tersedia di katalog
                                </p>
                            </div>

                            <a href="{{ route('customer.catalog.index', ['tenant' => $store->slug]) }}" class="w-full py-2.5 px-4 rounded-xl bg-[#214635] hover:bg-[#183528] text-white font-semibold text-sm text-center transition-colors">
                                Lihat Katalog Toko
                            </a>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-2xl p-8 text-center border border-stone-200/60 text-sm text-slate-500">
                    Belum ada mitra toko aktif yang ditampilkan.
                </div>
            @endif
        </section>

        <!-- 4. ALUR CARA SEWA -->
        <section id="cara-sewa" class="bg-white rounded-2xl p-6 sm:p-10 border border-stone-200/60 shadow-xs">
            <div class="max-w-xl mb-8">
                <h2 class="font-display text-xl sm:text-2xl font-bold text-[#214635]">Cara Sewa di NusaCamp</h2>
                <p class="text-sm text-slate-600 mt-1">Langkah singkat mulai dari memilih toko sampai perlengkapan siap dipakai.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-[#F6F3EB] rounded-2xl p-5">
                    <span class="w-8 h-8 rounded-xl bg-[#214635] text-white font-bold text-sm flex items-center justify-center mb-3">1</span>
                    <h3 class="font-display font-bold text-base text-[#214635] mb-1">Pilih Toko atau Alat</h3>
                    <p class="text-xs sm:text-sm text-slate-600">Cari mitra toko terdekat atau jelajahi katalog alat dari berbagai toko.</p>
                </div>
                <div class="bg-[#F6F3EB] rounded-2xl p-5">
                    <span class="w-8 h-8 rounded-xl bg-[#214635] text-white font-bold text-sm flex items-center justify-center mb-3">2</span>
                    <h3 class="font-display font-bold text-base text-[#214635] mb-1">Atur Jadwal & Pesanan</h3>
                    <p class="text-xs sm:text-sm text-slate-600">Tentukan alat dan tanggal penyewaan sesuai rencana pendakian atau camping kamu.</p>
                </div>
                <div class="bg-[#F6F3EB] rounded-2xl p-5">
                    <span class="w-8 h-8 rounded-xl bg-[#214635] text-white font-bold text-sm flex items-center justify-center mb-3">3</span>
                    <h3 class="font-display font-bold text-base text-[#214635] mb-1">Ambil & Mulai Petualangan</h3>
                    <p class="text-xs sm:text-sm text-slate-600">Lakukan konfirmasi/pembayaran lalu ambil perlengkapan di toko mitra.</p>
                </div>
            </div>
        </section>
    </main>

    <!-- ==========================================
         FOOTER
         ========================================== -->
    <footer class="bg-white border-t border-stone-200/70 py-8 mt-auto">
        <div class="max-w-[1280px] mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <div class="flex items-center gap-2.5">
                <span class="w-3 h-3 rounded-full bg-[#214635]"></span>
                <span class="font-semibold text-[#214635]">NusaCamp</span>
                <span>&copy; 2026 Platform Sewa Perlengkapan Outdoor Multi-Tenant.</span>
            </div>
            <div class="flex items-center gap-6">
                @if (\Illuminate\Support\Facades\Route::has('stores.index'))
                    <a href="{{ route('stores.index') }}" class="hover:text-[#214635] transition-colors">Temukan Toko</a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('customer.catalog.all'))
                    <a href="{{ route('customer.catalog.all') }}" class="hover:text-[#214635] transition-colors">Katalog Alat</a>
                @endif
            </div>
        </div>
    </footer>

    <script>
        if (window.lucide) lucide.createIcons();
    </script>
</body>
</html>