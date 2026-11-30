<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'RentalOutdoor — Platform Sewa Perlengkapan Outdoor' }}</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-[#F5F1E8] font-sans text-[#18231D] antialiased selection:bg-[#1F4D3A] selection:text-white">
    @php
        $user = auth()->user();
        $managedMembership = $user
            ? $user->tenantStaff()->where('is_active', true)->with('tenant')->first()
            : null;
        $managedTenant = $managedMembership?->tenant;
        $cartCount = count(session('rental_cart.items', []));

        $roleBadge = null;
        if ($user) {
            if ($user->isPlatformAdmin() && $managedTenant) {
                $roleBadge = 'Super Admin & Owner';
            } elseif ($user->isPlatformAdmin()) {
                $roleBadge = 'Super Admin Platform';
            } elseif ($managedTenant) {
                $roleBadge = ucfirst($managedMembership->role).' · '.$managedTenant->name;
            } else {
                $roleBadge = 'Pelanggan';
            }
        }
    @endphp

    <header class="sticky top-0 z-40 border-b border-[#DCE3DB] bg-white/95 backdrop-blur-md">
        <div class="mx-auto flex h-[72px] max-w-7xl items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
            {{-- Kiri: Logo Brand --}}
            <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1F4D3A] text-white shadow-xs transition-colors group-hover:bg-[#173b2c]">
                    <svg class="h-6 w-6" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M16 5L3 26H29L16 5Z" fill="#79967C" />
                        <path d="M16 14L9 26H23L16 14Z" fill="#FFFFFF" />
                    </svg>
                </div>
                <div>
                    <span class="block font-display text-lg font-bold leading-none tracking-tight text-[#1F4D3A]">
                        RentalOutdoor
                    </span>
                    <span class="text-[10px] font-semibold uppercase tracking-wider text-[#58665E]">
                        Outdoor Rental Hub
                    </span>
                </div>
            </a>

            {{-- Tengah: Navigasi Utama yang Bersih --}}
            <nav class="hidden items-center gap-8 md:flex" aria-label="Navigasi utama">
                <a
                    href="{{ route('home') }}"
                    class="relative py-2 text-sm font-semibold transition-colors {{ request()->routeIs('home', 'dashboard') ? 'text-[#1F4D3A] after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-full after:rounded-full after:bg-[#1F4D3A]' : 'text-[#58665E] hover:text-[#1F4D3A]' }}"
                >
                    Beranda
                </a>
                <a
                    href="{{ route('stores.index') }}"
                    class="relative py-2 text-sm font-semibold transition-colors {{ request()->routeIs('stores.index', 'customer.tenants.index') ? 'text-[#1F4D3A] after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-full after:rounded-full after:bg-[#1F4D3A]' : 'text-[#58665E] hover:text-[#1F4D3A]' }}"
                >
                    Temukan Toko
                </a>
                <a
                    href="{{ route('customer.catalog.all') }}"
                    class="relative py-2 text-sm font-semibold transition-colors {{ request()->routeIs('customer.catalog.*') ? 'text-[#1F4D3A] after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-full after:rounded-full after:bg-[#1F4D3A]' : 'text-[#58665E] hover:text-[#1F4D3A]' }}"
                >
                    Katalog Alat
                </a>
                <a
                    href="{{ route('home') }}#cara-sewa"
                    class="py-2 text-sm font-semibold text-[#58665E] transition-colors hover:text-[#1F4D3A]"
                >
                    Cara Sewa
                </a>
            </nav>

            {{-- Kanan: Aksi Minimalis (Keranjang + Dropdown Profil Profesional) --}}
            <div class="flex items-center gap-3">
                @auth
                    {{-- Ikon Keranjang dengan Badge --}}
                    <a
                        href="{{ route('rental.cart.index') }}"
                        title="Keranjang Sewa"
                        aria-label="Keranjang Sewa"
                        class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[#DCE3DB] bg-white text-[#18231D] transition-colors hover:border-[#1F4D3A] hover:bg-[#E7EFE7] hover:text-[#1F4D3A]"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                        </svg>
                        @if ($cartCount > 0)
                            <span class="absolute -top-1.5 -right-1.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-[#B45309] px-1 text-[10px] font-bold text-white">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    {{-- Dropdown Akun & Switcher Peran --}}
                    <div class="relative" id="user-menu-wrapper">
                        <button
                            type="button"
                            id="user-menu-button"
                            aria-expanded="false"
                            aria-haspopup="true"
                            class="flex cursor-pointer items-center gap-2.5 rounded-xl border border-[#DCE3DB] bg-white py-1.5 pr-3 pl-1.5 text-left transition-colors hover:border-[#1F4D3A] hover:bg-[#F5F1E8]/60"
                        >
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#1F4D3A] text-xs font-bold text-white">
                                {{ $user->initials() }}
                            </span>
                            <span class="hidden max-w-[140px] sm:block">
                                <span class="block truncate text-xs font-bold leading-tight text-[#18231D]">
                                    {{ $user->name }}
                                </span>
                                <span class="block truncate text-[11px] font-medium leading-tight text-[#58665E]">
                                    {{ $roleBadge }}
                                </span>
                            </span>
                            <svg class="h-4 w-4 text-[#58665E]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div
                            id="user-menu-dropdown"
                            class="hidden absolute right-0 mt-2 w-72 origin-top-right overflow-hidden rounded-2xl border border-[#DCE3DB] bg-white shadow-xl ring-1 ring-black/5"
                        >
                            {{-- Header Profil --}}
                            <div class="border-b border-[#DCE3DB] bg-[#F5F1E8]/70 px-4 py-3.5">
                                <p class="truncate text-sm font-bold text-[#18231D]">{{ $user->name }}</p>
                                <p class="truncate text-xs text-[#58665E]">{{ $user->email }}</p>
                                <span class="mt-2 inline-flex rounded-full bg-[#E7EFE7] px-2.5 py-0.5 text-[11px] font-bold text-[#1F4D3A]">
                                    {{ $roleBadge }}
                                </span>
                            </div>

                            {{-- Menu Mobile Navigasi --}}
                            <div class="border-b border-[#DCE3DB] p-1.5 md:hidden">
                                <a href="{{ route('home') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-[#18231D] hover:bg-[#F5F1E8]">Beranda</a>
                                <a href="{{ route('stores.index') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-[#18231D] hover:bg-[#F5F1E8]">Temukan Toko</a>
                                <a href="{{ route('customer.catalog.all') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-[#18231D] hover:bg-[#F5F1E8]">Katalog Alat</a>
                            </div>

                            {{-- Seksi Penyewaan (Pelanggan) --}}
                            <div class="p-1.5">
                                <p class="px-3 pt-1.5 pb-1 text-[10px] font-bold uppercase tracking-wider text-[#58665E]">
                                    Aktivitas Sewa
                                </p>
                                <a href="{{ route('customer.orders.index') }}" class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-[#18231D] hover:bg-[#F5F1E8]">
                                    <span>Pesanan Saya</span>
                                </a>
                                <a href="{{ route('rental.cart.index') }}" class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-medium text-[#18231D] hover:bg-[#F5F1E8]">
                                    <span>Keranjang Sewa</span>
                                    @if ($cartCount > 0)
                                        <span class="rounded-full bg-[#E7EFE7] px-2 py-0.5 text-xs font-bold text-[#1F4D3A]">{{ $cartCount }}</span>
                                    @endif
                                </a>
                                <a href="{{ route('checkout') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-[#18231D] hover:bg-[#F5F1E8]">
                                    Checkout Sewa
                                </a>
                            </div>

                            {{-- Seksi Pengelolaan (Admin Toko / Mitra / Super Admin) --}}
                            <div class="border-t border-[#DCE3DB] p-1.5">
                                <p class="px-3 pt-1.5 pb-1 text-[10px] font-bold uppercase tracking-wider text-[#58665E]">
                                    Pengelolaan
                                </p>
                                @if ($managedTenant)
                                    <a href="{{ route('tenant.dashboard', $managedTenant) }}" class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-semibold text-[#1F4D3A] hover:bg-[#E7EFE7]">
                                        <span>Admin Toko · {{ $managedTenant->name }}</span>
                                        <span>&rarr;</span>
                                    </a>
                                @elseif (! $user->isPlatformAdmin())
                                    <a href="{{ route('partner.create') }}" class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-semibold text-[#1F4D3A] hover:bg-[#E7EFE7]">
                                        <span>+ Buka Toko / Daftar Mitra</span>
                                    </a>
                                @endif

                                @if ($user->isPlatformAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-semibold text-[#B45309] hover:bg-[#FFF1D9]">
                                        <span>Panel Super Admin</span>
                                        <span>&rarr;</span>
                                    </a>
                                @endif
                            </div>

                            {{-- Seksi Akun & Logout --}}
                            <div class="border-t border-[#DCE3DB] p-1.5">
                                <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-[#58665E] hover:bg-[#F5F1E8] hover:text-[#18231D]">
                                    Pengaturan Akun
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full cursor-pointer rounded-lg px-3 py-2 text-left text-sm font-semibold text-[#A32D35] hover:bg-[#FCEDEE]">
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="rounded-xl px-4 py-2 text-sm font-semibold text-[#1F4D3A] transition-colors hover:bg-[#E7EFE7]"
                    >
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="rounded-xl bg-[#1F4D3A] px-4 py-2 text-sm font-semibold text-white shadow-xs transition-colors hover:bg-[#173b2c]"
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

    <footer class="mt-auto border-t border-[#173b2c] bg-[#1F4D3A] text-[#D8E9D9]">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">
                {{-- Kolom 1: Identitas Platform --}}
                <div class="space-y-4">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 text-white">
                            <svg class="h-6 w-6" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M16 5L3 26H29L16 5Z" fill="#79967C" />
                                <path d="M16 14L9 26H23L16 14Z" fill="#FFFFFF" />
                            </svg>
                        </div>
                        <div>
                            <span class="block font-display text-lg font-bold leading-none tracking-tight text-white">
                                RentalOutdoor
                            </span>
                            <span class="text-[10px] font-semibold uppercase tracking-wider text-[#B7D0BC]">
                                Outdoor Rental Hub
                            </span>
                        </div>
                    </a>
                    <p class="text-sm leading-relaxed text-[#D8E9D9]/90">
                        Platform penyewaan perlengkapan gunung &amp; camping multi-tenant yang menghubungkan pendaki dengan mitra toko outdoor lokal terverifikasi.
                    </p>
                </div>

                {{-- Kolom 2: Untuk Penyewa --}}
                <div>
                    <h3 class="font-display text-sm font-bold uppercase tracking-wider text-white">
                        Untuk Penyewa
                    </h3>
                    <ul class="mt-4 space-y-2.5 text-sm">
                        <li><a href="{{ route('home') }}" class="transition-colors hover:text-white">Beranda</a></li>
                        <li><a href="{{ route('stores.index') }}" class="transition-colors hover:text-white">Temukan Toko</a></li>
                        <li><a href="{{ route('customer.catalog.all') }}" class="transition-colors hover:text-white">Katalog Alat</a></li>
                        <li><a href="{{ route('home') }}#cara-sewa" class="transition-colors hover:text-white">Cara Sewa</a></li>
                        <li><a href="{{ route('rental.cart.index') }}" class="transition-colors hover:text-white">Keranjang Sewa</a></li>
                        <li><a href="{{ route('customer.orders.index') }}" class="transition-colors hover:text-white">Pesanan Saya</a></li>
                    </ul>
                </div>

                {{-- Kolom 3: Untuk Mitra Toko (Tenant) --}}
                <div>
                    <h3 class="font-display text-sm font-bold uppercase tracking-wider text-white">
                        Untuk Mitra Toko
                    </h3>
                    <p class="mt-4 text-sm leading-relaxed text-[#D8E9D9]/90">
                        Punya usaha rental alat camping? Kelola katalog, unit inventaris, pesanan, dan pencairan dana dalam satu dashboard.
                    </p>
                    <div class="mt-4 flex flex-col items-start gap-2.5">
                        @if ($managedTenant)
                            <a
                                href="{{ route('tenant.dashboard', $managedTenant) }}"
                                class="inline-flex items-center rounded-lg bg-[#E7EFE7] px-4 py-2 text-xs font-bold text-[#1F4D3A] transition-colors hover:bg-white"
                            >
                                Buka Panel {{ $managedTenant->name }} &rarr;
                            </a>
                        @else
                            <a
                                href="{{ route('partner.create') }}"
                                class="inline-flex items-center rounded-lg bg-[#E7EFE7] px-4 py-2 text-xs font-bold text-[#1F4D3A] transition-colors hover:bg-white"
                            >
                                + Daftar Jadi Mitra Toko
                            </a>
                        @endif

                        @guest
                            <a href="{{ route('login') }}" class="text-sm font-medium text-[#D8E9D9] underline-offset-4 hover:text-white hover:underline">
                                Masuk ke akun mitra
                            </a>
                        @endguest

                        @if ($user && $user->isPlatformAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-[#FFF1D9] underline-offset-4 hover:underline">
                                Panel Super Admin Platform
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Kolom 4: Standar & Jaminan Platform --}}
                <div>
                    <h3 class="font-display text-sm font-bold uppercase tracking-wider text-white">
                        Jaminan Platform
                    </h3>
                    <ul class="mt-4 space-y-3 text-sm text-[#D8E9D9]/90">
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#79967C]"></span>
                            <span>Katalog, stok, dan data pesanan terisolasi aman per mitra toko.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#79967C]"></span>
                            <span>Reservasi unit fisik tercatat saat ambil &amp; dicek saat kembali.</span>
                        </li>
                        <li class="flex items-start gap-2.5">
                            <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-[#79967C]"></span>
                            <span>Harga sewa harian, deposit jaminan, dan DP 50% transparan.</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-white/15 pt-6 text-xs text-[#B7D0BC] sm:flex-row">
                <p>&copy; {{ date('Y') }} RentalOutdoor — Platform Penyewaan Alat Outdoor Multi-Tenant.</p>
                <p>Dibangun dengan Laravel 13 · Livewire 4 · Multi-Tenant Architecture</p>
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
