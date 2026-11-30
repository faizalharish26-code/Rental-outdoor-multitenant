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

    <footer class="mt-auto border-t border-[#DCE3DB] bg-white py-7">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-4 px-4 text-sm text-[#58665E] sm:flex-row sm:px-6 lg:px-8">
            <div class="flex items-center gap-2.5">
                <span class="h-3 w-3 rounded-full bg-[#1F4D3A]"></span>
                <span class="font-bold text-[#1F4D3A]">RentalOutdoor</span>
                <span>&copy; 2026 Platform Sewa Perlengkapan Outdoor Multi-Tenant.</span>
            </div>
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="hover:text-[#1F4D3A]">Beranda</a>
                <a href="{{ route('stores.index') }}" class="hover:text-[#1F4D3A]">Temukan Toko</a>
                <a href="{{ route('customer.catalog.all') }}" class="hover:text-[#1F4D3A]">Katalog Alat</a>
                <a href="{{ route('partner.create') }}" class="font-semibold text-[#1F4D3A] hover:underline">Buka Toko</a>
            </div>
        </div>
    </footer>
</body>
</html>
