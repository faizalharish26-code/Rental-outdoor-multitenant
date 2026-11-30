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
        $managedTenant = auth()->check()
            ? auth()->user()->tenantStaff()->where('is_active', true)->with('tenant')->first()?->tenant
            : null;
        $cartCount = count(session('rental_cart.items', []));
    @endphp

    <header class="sticky top-0 z-40 border-b border-[#DCE3DB] bg-white">
        <div class="mx-auto flex h-20 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="group flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#1F4D3A] text-white shadow-sm transition-colors group-hover:bg-[#173b2c]">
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

            <nav class="hidden items-center gap-7 md:flex">
                <a
                    href="{{ route('home') }}"
                    class="relative py-1 text-sm font-semibold transition-colors {{ request()->routeIs('home', 'dashboard') ? 'text-[#1F4D3A] after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-full after:rounded-full after:bg-[#1F4D3A]' : 'text-[#58665E] hover:text-[#1F4D3A]' }}"
                >
                    Beranda
                </a>
                <a
                    href="{{ route('stores.index') }}"
                    class="relative py-1 text-sm font-semibold transition-colors {{ request()->routeIs('stores.index', 'customer.tenants.index') ? 'text-[#1F4D3A] after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-full after:rounded-full after:bg-[#1F4D3A]' : 'text-[#58665E] hover:text-[#1F4D3A]' }}"
                >
                    Temukan Toko
                </a>
                <a
                    href="{{ route('customer.catalog.all') }}"
                    class="relative py-1 text-sm font-semibold transition-colors {{ request()->routeIs('customer.catalog.*') ? 'text-[#1F4D3A] after:absolute after:bottom-0 after:left-0 after:h-0.5 after:w-full after:rounded-full after:bg-[#1F4D3A]' : 'text-[#58665E] hover:text-[#1F4D3A]' }}"
                >
                    Katalog Alat
                </a>
                <a
                    href="{{ route('home') }}#cara-sewa"
                    class="py-1 text-sm font-semibold text-[#58665E] transition-colors hover:text-[#1F4D3A]"
                >
                    Cara Sewa
                </a>
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a
                        href="{{ route('rental.cart.index') }}"
                        class="hidden rounded-lg bg-[#E7EFE7] px-3 py-2 text-xs font-semibold text-[#1F4D3A] hover:bg-[#d7e5d7] sm:inline-flex"
                    >
                        Keranjang{{ $cartCount > 0 ? " ({$cartCount})" : '' }}
                    </a>
                    <a
                        href="{{ route('customer.orders.index') }}"
                        class="rounded-lg bg-[#E7EFE7] px-3 py-2 text-xs font-semibold text-[#1F4D3A] hover:bg-[#d7e5d7] sm:text-sm"
                    >
                        Pesanan Saya
                    </a>
                    @if ($managedTenant)
                        <a
                            href="{{ route('tenant.dashboard', $managedTenant) }}"
                            class="hidden rounded-lg bg-[#1F4D3A] px-3.5 py-2 text-xs font-semibold text-white hover:bg-[#173b2c] lg:inline-flex sm:text-sm"
                        >
                            Admin Toko
                        </a>
                    @endif
                    @if (auth()->user()->isPlatformAdmin())
                        <a
                            href="{{ route('admin.dashboard') }}"
                            class="hidden rounded-lg bg-[#FFF1D9] px-3.5 py-2 text-xs font-semibold text-[#B45309] hover:bg-amber-200 lg:inline-flex sm:text-sm"
                        >
                            Super Admin
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button
                            type="submit"
                            class="cursor-pointer rounded-lg border border-[#DCE3DB] px-3 py-2 text-xs font-semibold text-[#58665E] hover:bg-[#F5F1E8] sm:text-sm"
                        >
                            Keluar
                        </button>
                    </form>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="rounded-lg bg-[#E7EFE7] px-4 py-2.5 text-sm font-semibold text-[#1F4D3A] transition-colors hover:bg-[#d7e5d7]"
                    >
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="hidden rounded-lg bg-[#1F4D3A] px-4 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-[#173b2c] sm:inline-flex"
                        >
                            Daftar
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    @auth
        <div class="border-b border-[#DCE3DB] bg-[#E7EFE7]/70">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-2.5 text-xs sm:px-6 sm:text-sm lg:px-8">
                <p class="font-medium text-[#1F4D3A]">
                    Halo, <span class="font-bold">{{ auth()->user()->name }}</span>
                </p>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('checkout') }}" class="rounded-lg border border-[#DCE3DB] bg-white px-3 py-1 font-semibold text-[#1F4D3A] hover:bg-[#F5F1E8]">
                        Checkout Sewa
                    </a>
                    <a href="{{ route('rental.cart.index') }}" class="rounded-lg border border-[#DCE3DB] bg-white px-3 py-1 font-semibold text-[#1F4D3A] hover:bg-[#F5F1E8] sm:hidden">
                        Keranjang{{ $cartCount > 0 ? " ({$cartCount})" : '' }}
                    </a>
                    @if ($managedTenant)
                        <a href="{{ route('tenant.dashboard', $managedTenant) }}" class="rounded-lg border border-[#DCE3DB] bg-white px-3 py-1 font-semibold text-[#1F4D3A] hover:bg-[#F5F1E8]">
                            Kelola {{ $managedTenant->name }}
                        </a>
                    @else
                        <a href="{{ route('partner.create') }}" class="rounded-lg border border-[#1F4D3A] bg-[#1F4D3A] px-3 py-1 font-semibold text-white hover:bg-[#173b2c]">
                            + Buka Toko / Daftar Mitra
                        </a>
                    @endif
                    @if (auth()->user()->isPlatformAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-amber-200 bg-[#FFF1D9] px-3 py-1 font-semibold text-[#B45309] hover:bg-amber-100">
                            Panel Super Admin
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="rounded-lg border border-[#DCE3DB] bg-white px-3 py-1 font-medium text-[#58665E] hover:bg-[#F5F1E8]">
                        Pengaturan Akun
                    </a>
                </div>
            </div>
        </div>
    @endauth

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
                        <li>
                            <a href="{{ route('home') }}" class="transition-colors hover:text-white">Beranda</a>
                        </li>
                        <li>
                            <a href="{{ route('stores.index') }}" class="transition-colors hover:text-white">Temukan Toko</a>
                        </li>
                        <li>
                            <a href="{{ route('customer.catalog.all') }}" class="transition-colors hover:text-white">Katalog Alat</a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#cara-sewa" class="transition-colors hover:text-white">Cara Sewa</a>
                        </li>
                        <li>
                            <a href="{{ route('rental.cart.index') }}" class="transition-colors hover:text-white">Keranjang Sewa</a>
                        </li>
                        <li>
                            <a href="{{ route('customer.orders.index') }}" class="transition-colors hover:text-white">Pesanan Saya</a>
                        </li>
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

                        @if (auth()->check() && auth()->user()->isPlatformAdmin())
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
</body>
</html>
