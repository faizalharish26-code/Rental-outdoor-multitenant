<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>

    <body class="min-h-screen bg-[#FAF8F4] font-sans text-[#1C1B18] antialiased dark:bg-zinc-900 dark:text-zinc-100">
        @php
            $routeTenant = request()->route('tenant');
            $tenantContext = $routeTenant instanceof \App\Models\Tenant
                ? $routeTenant
                : null;

            $brandHref = $tenantContext
                ? route('tenant.dashboard', $tenantContext)
                : (auth()->user()?->isPlatformAdmin() ? route('admin.dashboard') : route('home'));

            $user = auth()->user();
            $managedTenants = $user
                ? $user->tenantStaff()
                    ->where('is_active', true)
                    ->whereHas('tenant', fn ($q) => $q->where('status', 'active'))
                    ->with('tenant')
                    ->get()
                    ->pluck('tenant')
                    ->filter()
                : collect();
            $managedTenant = $managedTenants->first();
        @endphp

        <flux:sidebar
            sticky
            collapsible="mobile"
            class="border-e border-[#E4DDD2] bg-white dark:border-zinc-700 dark:bg-zinc-950"
        >
            <flux:sidebar.header class="h-[70px] border-b border-[#E4DDD2] px-4">
                <a href="{{ $brandHref }}" class="font-serif text-xl font-medium tracking-[-0.02em] text-[#1C1B18] dark:text-white" wire:navigate>
                    RentalOutdoor
                </a>

                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group
                    :heading="$tenantContext ? $tenantContext->name : (auth()->user()?->isPlatformAdmin() ? 'Super Admin' : 'Akun')"
                    class="grid"
                >
                    @if ($tenantContext)
                        <flux:sidebar.item
                            icon="home"
                            :href="route('tenant.dashboard', $tenantContext)"
                            :current="request()->routeIs('tenant.dashboard')"
                            wire:navigate
                        >
                            Ringkasan
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="archive-box"
                            :href="route('tenant.products.index', $tenantContext)"
                            :current="request()->routeIs('tenant.products.*')"
                            wire:navigate
                        >
                            Produk
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="tag"
                            :href="route('tenant.categories.index', $tenantContext)"
                            :current="request()->routeIs('tenant.categories.*')"
                            wire:navigate
                        >
                            Kategori
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="clipboard-document-list"
                            :href="route('tenant.orders.index', $tenantContext)"
                            :current="request()->routeIs('tenant.orders.*')"
                            wire:navigate
                        >
                            Pesanan
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="archive-box"
                            :href="route('tenant.inventory.index', $tenantContext)"
                            :current="request()->routeIs('tenant.inventory.*')"
                            wire:navigate
                        >
                            Inventaris
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="clipboard-document-check"
                            :href="route('tenant.stock-opname.index', $tenantContext)"
                            :current="request()->routeIs('tenant.stock-opname.*')"
                            wire:navigate
                        >
                            Stok Opname
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="building-storefront"
                            :href="route('tenant.profile.edit', $tenantContext)"
                            :current="request()->routeIs('tenant.profile.*')"
                            wire:navigate
                        >
                            Profil Toko
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="users"
                            :href="route('tenant.staff.index', $tenantContext)"
                            :current="request()->routeIs('tenant.staff.*')"
                            wire:navigate
                        >
                            Tim &amp; Akses
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="star"
                            :href="route('tenant.reviews.index', $tenantContext)"
                            :current="request()->routeIs('tenant.reviews.*')"
                            wire:navigate
                        >
                            Ulasan
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="banknotes"
                            :href="route('tenant.finance.index', $tenantContext)"
                            :current="request()->routeIs('tenant.finance.*')"
                            wire:navigate
                        >
                            Keuangan &amp; Pencairan
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="arrow-uturn-left"
                            :href="route('home')"
                        >
                            Kembali ke Beranda
                        </flux:sidebar.item>
                    @elseif (auth()->user()?->isPlatformAdmin())
                        <flux:sidebar.item
                            icon="shield-check"
                            :href="route('admin.dashboard')"
                            :current="request()->routeIs('admin.dashboard')"
                            wire:navigate
                        >
                            Ringkasan Platform
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="building-office-2"
                            :href="route('admin.tenants.index')"
                            :current="request()->routeIs('admin.tenants.*')"
                            wire:navigate
                        >
                            Daftar Tenant
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="banknotes"
                            :href="route('admin.payouts.index')"
                            :current="request()->routeIs('admin.payouts.*')"
                            wire:navigate
                        >
                            Pencairan Dana
                        </flux:sidebar.item>

                        {{-- Disembunyikan sementara untuk presentasi (route & halaman tetap aktif)
                        <flux:sidebar.item
                            icon="signal"
                            :href="route('admin.integrations.index')"
                            :current="request()->routeIs('admin.integrations.*')"
                            wire:navigate
                        >
                            Status Integrasi
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="document-magnifying-glass"
                            :href="route('admin.audit-logs.index')"
                            :current="request()->routeIs('admin.audit-logs.*')"
                            wire:navigate
                        >
                            Log Audit
                        </flux:sidebar.item>
                        --}}

                        <flux:sidebar.item
                            icon="arrow-uturn-left"
                            :href="route('home')"
                        >
                            Kembali ke Beranda
                        </flux:sidebar.item>
                    @else
                        <flux:sidebar.item
                            icon="arrow-uturn-left"
                            :href="route('home')"
                        >
                            Kembali ke Beranda
                        </flux:sidebar.item>

                        @if ($managedTenant)
                            <flux:sidebar.item
                                icon="building-storefront"
                                :href="route('tenant.dashboard', $managedTenant)"
                                wire:navigate
                            >
                                Admin Toko · {{ $managedTenant->name }}
                            </flux:sidebar.item>
                        @endif

                        <flux:sidebar.item
                            icon="cog"
                            :href="route('profile.edit')"
                            :current="request()->routeIs('profile.edit', 'security.edit', 'appearance.edit')"
                            wire:navigate
                        >
                            Pengaturan Akun
                        </flux:sidebar.item>
                    @endif
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            @if ($tenantContext)
                <div class="rounded-[4px] border border-[#E4DDD2] bg-[#FAF8F4] p-3 text-xs text-[#66625A]">
                    <p class="font-medium text-[#1C1B18]">Katalog Publik</p>
                    <a
                        href="{{ route('customer.catalog.index', $tenantContext) }}"
                        class="mt-1 inline-flex items-center font-medium text-[#2B3E2F] hover:underline"
                    >
                        Lihat katalog toko &rarr;
                    </a>
                </div>
            @endif
        </flux:sidebar>

        <flux:header sticky class="h-[70px] border-b border-[#E4DDD2] bg-[#FAF8F4]/95 px-4 backdrop-blur-sm sm:px-6 lg:px-8">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <div class="flex items-center gap-3">
                @if ($tenantContext)
                    <span class="hidden rounded-[4px] border border-[#E4DDD2] bg-white px-3 py-1 text-xs font-medium text-[#2B3E2F] sm:inline-flex">
                        Admin Toko &middot; {{ $tenantContext->name }}
                    </span>
                @elseif (request()->routeIs('admin.*'))
                    <span class="hidden rounded-[4px] border border-[#9A4A28]/30 bg-[#FDF6EE] px-3 py-1 text-xs font-medium text-[#9A4A28] sm:inline-flex">
                        Super Admin Platform
                    </span>
                @else
                    <span class="hidden rounded-[4px] border border-[#E4DDD2] bg-white px-3 py-1 text-xs font-medium text-[#66625A] sm:inline-flex">
                        Pengaturan Akun
                    </span>
                @endif
            </div>

            <flux:spacer />

            <nav class="mr-4 hidden items-center gap-6 text-sm text-[#66625A] md:flex">
                <a href="{{ route('home') }}" class="transition-colors hover:text-[#1C1B18]">Beranda</a>
                <a href="{{ route('stores.index') }}" class="transition-colors hover:text-[#1C1B18]">Toko Rental</a>
                <a href="{{ route('customer.catalog.all') }}" class="transition-colors hover:text-[#1C1B18]">Katalog Alat</a>
            </nav>

            @auth
                <flux:dropdown position="bottom" align="end">
                    <flux:profile
                        :name="auth()->user()->name"
                        :initials="auth()->user()->initials()"
                        :avatar="auth()->user()->avatarUrl()"
                        icon-trailing="chevron-down"
                    />

                    <flux:menu class="w-64">
                        <flux:menu.radio.group>
                            <div class="p-0 text-sm font-normal">
                                <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                    <flux:avatar
                                        :name="auth()->user()->name"
                                        :initials="auth()->user()->initials()"
                                        :src="auth()->user()->avatarUrl()"
                                    />

                                    <div class="grid flex-1 text-start text-sm leading-tight">
                                        <flux:heading class="truncate">
                                            {{ auth()->user()->name }}
                                        </flux:heading>

                                        <flux:text class="truncate">
                                            {{ auth()->user()->email }}
                                        </flux:text>
                                    </div>
                                </div>
                            </div>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <flux:menu.radio.group>
                            <flux:menu.item :href="route('home')" icon="home">
                                Beranda Utama
                            </flux:menu.item>
                            <flux:menu.item :href="route('customer.orders.index')" icon="clipboard-document-list">
                                Pesanan Saya
                            </flux:menu.item>
                            @foreach ($managedTenants as $mt)
                                <flux:menu.item :href="route('tenant.dashboard', $mt)" icon="building-storefront" wire:navigate>
                                    Admin Toko &middot; {{ $mt->name }}
                                </flux:menu.item>
                            @endforeach
                            @if (auth()->user()->isPlatformAdmin())
                                <flux:menu.item :href="route('admin.dashboard')" icon="shield-check" wire:navigate>
                                    Panel Super Admin
                                </flux:menu.item>
                            @endif
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <flux:menu.radio.group>
                            <flux:menu.item
                                :href="route('profile.edit')"
                                icon="cog"
                                wire:navigate
                            >
                                Pengaturan akun
                            </flux:menu.item>
                        </flux:menu.radio.group>

                        <flux:menu.separator />

                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf

                            <flux:menu.item
                                as="button"
                                type="submit"
                                icon="arrow-right-start-on-rectangle"
                                class="w-full cursor-pointer"
                                data-test="logout-button"
                            >
                                Keluar
                            </flux:menu.item>
                        </form>
                    </flux:menu>
                </flux:dropdown>
            @else
                <a
                    href="{{ route('login') }}"
                    class="rounded-lg bg-[#E7EFE7] px-3 py-1.5 text-sm font-semibold text-[#1F4D3A]"
                >
                    Masuk
                </a>
            @endauth
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>