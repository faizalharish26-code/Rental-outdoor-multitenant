<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>

    <body class="min-h-screen bg-[#F5F1E8] text-[#18231D] antialiased dark:bg-zinc-900 dark:text-zinc-100">
        @php
            $routeTenant = request()->route('tenant');
            $tenantContext = $routeTenant instanceof \App\Models\Tenant
                ? $routeTenant
                : null;

            $brandHref = $tenantContext
                ? route('tenant.dashboard', $tenantContext)
                : route('dashboard');
        @endphp

        <flux:sidebar
            sticky
            collapsible="mobile"
            class="border-e border-[#DCE3DB] bg-white dark:border-zinc-700 dark:bg-zinc-950"
        >
            <flux:sidebar.header>
                <x-app-logo
                    :sidebar="true"
                    :href="$brandHref"
                    wire:navigate
                />

                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group
                    :heading="$tenantContext ? $tenantContext->name : __('Platform')"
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
                    @else
                        <flux:sidebar.item
                            icon="home"
                            :href="route('dashboard')"
                            :current="request()->routeIs('dashboard')"
                            wire:navigate
                        >
                            Dashboard
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="shopping-cart"
                            :href="route('rental.cart.index')"
                            :current="request()->routeIs('rental.cart.*')"
                            wire:navigate
                        >
                            Keranjang Sewa
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="clipboard-document-list"
                            :href="route('customer.orders.index')"
                            :current="request()->routeIs('customer.orders.*')"
                            wire:navigate
                        >
                            Pesanan Saya
                        </flux:sidebar.item>

                        <flux:sidebar.item
                            icon="building-storefront"
                            :href="route('partner.create')"
                            :current="request()->routeIs('partner.*')"
                            wire:navigate
                        >
                            Buka Toko / Mitra
                        </flux:sidebar.item>

                        @if (auth()->user()?->isPlatformAdmin())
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
                        @endif
                    @endif
                </flux:sidebar.group>
            </flux:sidebar.nav>

            <flux:spacer />

            @auth
                <x-desktop-user-menu
                    class="hidden lg:block"
                    :name="auth()->user()->name"
                />
            @else
                <a
                    href="{{ route('login') }}"
                    class="hidden rounded-lg bg-[#E7EFE7] px-3 py-2 text-center text-sm font-semibold text-[#1F4D3A] hover:bg-[#d7e5d7] lg:block"
                >
                    Masuk
                </a>
            @endauth
        </flux:sidebar>

        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            @auth
                <flux:dropdown position="top" align="end">
                    <flux:profile
                        :initials="auth()->user()->initials()"
                        icon-trailing="chevron-down"
                    />

                    <flux:menu>
                        <flux:menu.radio.group>
                            <div class="p-0 text-sm font-normal">
                                <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                    <flux:avatar
                                        :name="auth()->user()->name"
                                        :initials="auth()->user()->initials()"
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