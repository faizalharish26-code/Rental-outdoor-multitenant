<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'RentalOutdoor — Sewa Perlengkapan Gunung & Camping' }}</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#FAF8F4] font-sans text-[#1C1B18] antialiased selection:bg-[#2B3E2F] selection:text-white">
    @php
        $user = auth()->user();
        $managedMemberships = $user
            ? $user->tenantStaff()
                ->where('is_active', true)
                ->whereHas('tenant', fn ($q) => $q->where('status', 'active'))
                ->with('tenant')
                ->get()
            : collect();
        $managedMembership = $managedMemberships->first();
        $managedTenant = $managedMembership?->tenant;
        $cartCount = (int) collect(session('rental_cart.items', []))
            ->sum(fn ($item) => (int) ($item['quantity'] ?? 1));

        $roleLabel = null;
        if ($user) {
            if ($user->isPlatformAdmin() && $managedTenant) {
                $roleLabel = 'Super Admin & Pemilik Toko';
            } elseif ($user->isPlatformAdmin()) {
                $roleLabel = 'Super Admin';
            } elseif ($managedTenant) {
                $roleLabel = ucfirst($managedMembership->role).' di '.$managedTenant->name;
            } else {
                $roleLabel = 'Pelanggan';
            }
        }
    @endphp

    {{-- Header Tenang & Ringan (Snow Peak / Kinfolk) --}}
    <header class="sticky top-0 z-40 border-b border-[#E4DDD2] bg-[#FAF8F4]/95 backdrop-blur-sm">
        <div class="mx-auto flex h-[70px] max-w-[1360px] items-center justify-between gap-6 px-5 sm:px-8 lg:px-12">
            {{-- Wordmark Serif --}}
            <a href="{{ route('home') }}" class="shrink-0 font-serif text-[22px] font-medium tracking-[-0.02em] text-[#1C1B18]">
                RentalOutdoor
            </a>

            {{-- Navigasi Utama --}}
            <nav class="hidden items-center gap-8 text-[14px] md:flex" aria-label="Navigasi utama">
                <a
                    href="{{ route('home') }}"
                    class="transition-colors {{ request()->routeIs('home', 'dashboard') ? 'font-medium text-[#1C1B18] underline decoration-[#2B3E2F] decoration-1 underline-offset-[6px]' : 'text-[#66625A] hover:text-[#1C1B18]' }}"
                >
                    Beranda
                </a>
                <a
                    href="{{ route('stores.index') }}"
                    class="transition-colors {{ request()->routeIs('stores.index', 'customer.tenants.index', 'customer.catalog.index', 'customer.catalog.show') ? 'font-medium text-[#1C1B18] underline decoration-[#2B3E2F] decoration-1 underline-offset-[6px]' : 'text-[#66625A] hover:text-[#1C1B18]' }}"
                >
                    Toko Rental
                </a>
                <a
                    href="{{ route('customer.catalog.all') }}"
                    class="transition-colors {{ request()->routeIs('customer.catalog.all') ? 'font-medium text-[#1C1B18] underline decoration-[#2B3E2F] decoration-1 underline-offset-[6px]' : 'text-[#66625A] hover:text-[#1C1B18]' }}"
                >
                    Katalog Alat
                </a>
                @auth
                    @if (! $user->isPlatformAdmin())
                        <a
                            href="{{ route('customer.orders.index') }}"
                            class="transition-colors {{ request()->routeIs('customer.orders.*', 'payments.*', 'customer.reviews.*', 'customer.disputes.*') ? 'font-medium text-[#1C1B18] underline decoration-[#2B3E2F] decoration-1 underline-offset-[6px]' : 'text-[#66625A] hover:text-[#1C1B18]' }}"
                        >
                            Pesanan
                        </a>
                    @endif
                @endauth
            </nav>

            {{-- Aksi Kanan Minimalis --}}
            <div class="flex items-center gap-5 text-[14px]">
                @auth
                    @if ($user->isPlatformAdmin())
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="text-xs font-medium text-[#9A4A28] transition-colors hover:underline"
                        >
                            Panel Super Admin &rarr;
                        </a>
                    @else
                        <a
                            href="{{ route('rental.cart.index') }}"
                            title="Keranjang"
                            aria-label="Keranjang ({{ $cartCount }})"
                            class="relative inline-flex items-center justify-center rounded-[4px] p-1.5 text-[#1C1B18] transition-colors hover:bg-[#F1ECE3] hover:text-[#2B3E2F]"
                        >
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="8" cy="21" r="1"/>
                                <circle cx="19" cy="21" r="1"/>
                                <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                            </svg>
                            <span class="sr-only">Keranjang</span>
                            <span class="absolute -top-1 -right-1.5 inline-flex h-4 min-w-[16px] items-center justify-center rounded-full px-1 text-[10px] font-bold tabular-nums {{ $cartCount > 0 ? 'bg-[#9A4A28] text-white' : 'bg-[#E4DDD2] text-[#66625A]' }}">
                                {{ $cartCount }}
                            </span>
                        </a>
                    @endif

                    <div class="relative" id="user-menu-wrapper">
                        <button
                            type="button"
                            id="user-menu-button"
                            aria-expanded="false"
                            aria-haspopup="true"
                            class="flex cursor-pointer items-center gap-2.5 border-l border-[#E4DDD2] pl-5 text-[#1C1B18] transition-colors hover:text-[#2B3E2F]"
                        >
                            @if ($user->avatarUrl())
                                <img
                                    src="{{ $user->avatarUrl() }}"
                                    alt="{{ $user->name }}"
                                    class="h-8 w-8 shrink-0 rounded-full border border-[#E4DDD2] object-cover"
                                >
                            @else
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-[#2B3E2F] text-[11px] font-semibold text-white">
                                    {{ $user->initials() }}
                                </span>
                            @endif
                            <span class="hidden max-w-[140px] truncate font-medium sm:inline">{{ $user->name }}</span>
                            <svg class="h-3.5 w-3.5 text-[#66625A]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div
                            id="user-menu-dropdown"
                            class="hidden absolute right-0 mt-3 w-64 border border-[#E4DDD2] bg-white shadow-lg"
                        >
                            <div class="flex items-center gap-3 border-b border-[#E4DDD2] bg-[#FAF8F4] px-4 py-3.5">
                                @if ($user->avatarUrl())
                                    <img
                                        src="{{ $user->avatarUrl() }}"
                                        alt="{{ $user->name }}"
                                        class="h-10 w-10 shrink-0 rounded-full border border-[#E4DDD2] object-cover"
                                    >
                                @else
                                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#2B3E2F] text-xs font-semibold text-white">
                                        {{ $user->initials() }}
                                    </span>
                                @endif
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-[#1C1B18]">{{ $user->name }}</p>
                                    <p class="truncate text-xs text-[#66625A]">{{ $user->email }}</p>
                                    <p class="mt-0.5 truncate text-[11px] font-medium text-[#2B3E2F]">{{ $roleLabel }}</p>
                                </div>
                            </div>

                            <div class="border-b border-[#E4DDD2] py-1 md:hidden">
                                <a href="{{ route('home') }}" class="block px-4 py-2 text-sm text-[#1C1B18] hover:bg-[#FAF8F4]">Beranda</a>
                                <a href="{{ route('stores.index') }}" class="block px-4 py-2 text-sm text-[#1C1B18] hover:bg-[#FAF8F4]">Toko Rental</a>
                                <a href="{{ route('customer.catalog.all') }}" class="block px-4 py-2 text-sm text-[#1C1B18] hover:bg-[#FAF8F4]">Katalog Alat</a>
                            </div>

                            @if (! $user->isPlatformAdmin())
                                <div class="py-1.5">
                                    <a href="{{ route('customer.orders.index') }}" class="block px-4 py-2 text-sm text-[#1C1B18] hover:bg-[#FAF8F4]">
                                        Pesanan Saya
                                    </a>
                                    <a href="{{ route('rental.cart.index') }}" class="flex items-center justify-between px-4 py-2 text-sm text-[#1C1B18] hover:bg-[#FAF8F4]">
                                        <span>Keranjang Sewa</span>
                                        <span class="text-xs tabular-nums text-[#66625A]">{{ $cartCount }}</span>
                                    </a>
                                    @if ($cartCount > 0)
                                        <a href="{{ route('checkout') }}" class="mx-3 my-1.5 block rounded-[4px] bg-[#2B3E2F] px-3 py-2 text-center text-xs font-medium text-white hover:bg-[#1F2E22]">
                                            Lanjut ke Checkout
                                        </a>
                                    @endif
                                </div>
                            @endif

                            <div class="border-t border-[#E4DDD2] py-1.5">
                                @if ($managedMemberships->isNotEmpty())
                                    @foreach ($managedMemberships as $membership)
                                        @if ($membership->tenant)
                                            <a href="{{ route('tenant.dashboard', $membership->tenant) }}" class="block px-4 py-2 text-sm font-medium text-[#2B3E2F] hover:bg-[#FAF8F4]">
                                                Kelola {{ $membership->tenant->name }} &rarr;
                                            </a>
                                        @endif
                                    @endforeach
                                @elseif (! $user->isPlatformAdmin())
                                    <a href="{{ route('partner.create') }}" class="block px-4 py-2 text-sm font-medium text-[#2B3E2F] hover:bg-[#FAF8F4]">
                                        Daftar sebagai mitra toko
                                    </a>
                                @endif

                                @if ($user->isPlatformAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm font-medium text-[#9A4A28] hover:bg-[#FAF8F4]">
                                        Panel Super Admin &rarr;
                                    </a>
                                @endif
                            </div>

                            <div class="border-t border-[#E4DDD2] py-1.5">
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-[#66625A] hover:bg-[#FAF8F4] hover:text-[#1C1B18]">
                                    Pengaturan akun
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full cursor-pointer px-4 py-2 text-left text-sm text-[#9A4A28] hover:bg-[#FAF8F4]">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="text-[#66625A] transition-colors hover:text-[#1C1B18]">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-[13px] font-medium text-white transition-colors hover:bg-[#1F2E22]"
                        >
                            Daftar
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <div class="flex-1">
        <main>
            {{ $slot }}
        </main>
    </div>

    {{-- Footer Tenang & Editorial --}}
    <footer class="mt-auto border-t border-[#E4DDD2] bg-[#F1ECE3] text-[#66625A]">
        <div class="mx-auto max-w-[1360px] px-5 py-14 sm:px-8 lg:px-12">
            <div class="grid gap-10 md:grid-cols-12">
                <div class="md:col-span-5">
                    <a href="{{ route('home') }}" class="font-serif text-2xl font-medium tracking-[-0.02em] text-[#1C1B18]">
                        RentalOutdoor
                    </a>
                    <p class="mt-3 max-w-sm text-sm leading-relaxed text-[#66625A]">
                        Menghubungkan pendaki dan pekemah dengan toko penyewaan lokal. Stok unit fisik tercatat jelas, harga harian transparan, dan pengambilan langsung di toko.
                    </p>
                </div>

                <div class="md:col-span-2">
                    <h3 class="text-xs font-semibold uppercase tracking-[0.12em] text-[#1C1B18]">Jelajahi</h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-[#1C1B18]">Beranda</a></li>
                        <li><a href="{{ route('stores.index') }}" class="hover:text-[#1C1B18]">Daftar Toko</a></li>
                        <li><a href="{{ route('customer.catalog.all') }}" class="hover:text-[#1C1B18]">Katalog Alat</a></li>
                        <li><a href="{{ route('customer.orders.index') }}" class="hover:text-[#1C1B18]">Pesanan Saya</a></li>
                    </ul>
                </div>

                <div class="md:col-span-5">
                    <h3 class="text-xs font-semibold uppercase tracking-[0.12em] text-[#1C1B18]">Untuk Pemilik Toko</h3>
                    <p class="mt-4 max-w-md text-sm leading-relaxed text-[#66625A]">
                        Kelola inventaris tenda, carrier, dan jadwal penyewaan toko outdoor Anda dalam satu tempat.
                    </p>
                    <div class="mt-4 flex flex-wrap items-center gap-4">
                        @if ($managedTenant)
                            <a href="{{ route('tenant.dashboard', $managedTenant) }}" class="rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-xs font-medium text-white hover:bg-[#1F2E22]">
                                Buka panel {{ $managedTenant->name }}
                            </a>
                        @else
                            <a href="{{ route('partner.create') }}" class="rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-xs font-medium text-white hover:bg-[#1F2E22]">
                                Daftar sebagai mitra
                            </a>
                        @endif

                        @if ($user && $user->isPlatformAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-xs font-medium text-[#9A4A28] underline underline-offset-4">
                                Panel Super Admin
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="mt-12 flex flex-col items-start justify-between gap-2 border-t border-[#E4DDD2] pt-6 text-xs text-[#66625A] sm:flex-row sm:items-center">
                <p>&copy; {{ date('Y') }} RentalOutdoor.</p>
                <p>Sewa perlengkapan gunung &amp; camping dari toko lokal.</p>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const btn = document.getElementById('user-menu-button');
            const menu = document.getElementById('user-menu-dropdown');
            const wrapper = document.getElementById('user-menu-wrapper');
            if (!btn || !menu || !wrapper) return;

            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                const isOpen = !menu.classList.contains('hidden');
                menu.classList.toggle('hidden', isOpen);
                btn.setAttribute('aria-expanded', String(!isOpen));
            });

            document.addEventListener('click', function (e) {
                if (!wrapper.contains(e.target)) {
                    menu.classList.add('hidden');
                    btn.setAttribute('aria-expanded', 'false');
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    menu.classList.add('hidden');
                    btn.setAttribute('aria-expanded', 'false');
                }
            });
        })();
    </script>
</body>
</html>
