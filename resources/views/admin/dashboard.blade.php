<x-layouts::app title="Ringkasan platform">
    <main class="mx-auto max-w-6xl space-y-6 p-4 sm:p-8">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-amber-800 dark:text-amber-300">
                    Super Admin Platform
                </p>
                <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight">
                    Ringkasan &amp; monitoring lintas tenant
                </h1>
                <p class="mt-2 text-zinc-600 dark:text-zinc-300">
                    Pantau status toko outdoor, volume pesanan platform, dan aktivitas audit terbaru.
                </p>
            </div>

            <div class="flex flex-wrap gap-2">
                <a
                    href="{{ route('admin.tenants.create') }}"
                    class="rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-sm font-semibold text-white hover:bg-[#2B3E2F]"
                >
                    + Daftarkan tenant
                </a>
                <a
                    href="{{ route('admin.payouts.index') }}"
                    class="rounded-[4px] border border-[#D4CBBD] bg-white px-4 py-2 text-sm font-medium text-[#1C1B18] hover:bg-[#F1ECE3]"
                >
                    Pencairan &amp; komisi
                </a>
                {{-- Disembunyikan sementara untuk presentasi
                <a
                    href="{{ route('admin.audit-logs.index') }}"
                    class="rounded-[4px] border border-zinc-300 px-4 py-2 text-sm font-medium hover:bg-zinc-100 dark:border-zinc-700 dark:hover:bg-zinc-800"
                >
                    Lihat log audit
                </a>
                --}}
            </div>
        </header>

        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-950">
                <p class="text-xs font-medium uppercase tracking-wide text-[#66625A]">Total tenant</p>
                <p class="mt-2 text-3xl font-bold text-[#2B3E2F] dark:text-white">{{ $tenantCount }}</p>
                <p class="mt-1 text-xs text-[#66625A]">
                    {{ $activeTenantCount }} aktif · {{ $inactiveTenantCount }} nonaktif/suspend
                </p>
            </div>

            <div class="rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-950">
                <p class="text-xs font-medium uppercase tracking-wide text-[#66625A]">Total produk</p>
                <p class="mt-2 text-3xl font-bold text-[#2B3E2F] dark:text-white">{{ $productCount }}</p>
                <p class="mt-1 text-xs text-[#66625A]">Lintas seluruh tenant</p>
            </div>

            <div class="rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-950">
                <p class="text-xs font-medium uppercase tracking-wide text-[#66625A]">Total pesanan</p>
                <p class="mt-2 text-3xl font-bold text-[#2B3E2F] dark:text-white">{{ $orderCount }}</p>
                <p class="mt-1 text-xs text-[#66625A]">Seluruh transaksi platform</p>
            </div>

            <div class="rounded-[4px] border border-[#E4DDD2] bg-[#F1ECE3] p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-950">
                <p class="text-xs font-medium uppercase tracking-wide text-[#2B3E2F]">Komisi platform ({{ rtrim(rtrim(number_format($commissionRate, 2, '.', ''), '0'), '.') }}%)</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-[#2B3E2F] dark:text-white">Rp {{ number_format($platformCommissionRevenue, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-[#2B3E2F]/80">
                    <a href="{{ route('admin.payouts.index') }}" class="underline hover:text-[#1C1B18]">Atur persentase komisi &rarr;</a>
                </p>
            </div>
        </section>

        <div class="grid gap-6">
            <section class="overflow-hidden rounded-[4px] border border-[#E4DDD2] bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-950">
                <div class="flex items-center justify-between border-b border-zinc-200 px-5 py-4 dark:border-zinc-800">
                    <h2 class="text-lg font-semibold">Tenant terbaru</h2>
                    <a href="{{ route('admin.tenants.index') }}" class="text-sm font-medium text-emerald-700 hover:underline dark:text-emerald-400">
                        Lihat semua
                    </a>
                </div>
                <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @forelse ($recentTenants as $tenant)
                        <div class="flex items-center justify-between gap-4 px-5 py-3.5 text-sm">
                            <div>
                                <a href="{{ route('admin.tenants.show', $tenant) }}" class="font-semibold hover:underline">
                                    {{ $tenant->name }}
                                </a>
                                <p class="text-xs text-zinc-500">
                                    {{ $tenant->products_count }} produk · {{ $tenant->orders_count }} pesanan · {{ $tenant->staff_count }} staf
                                </p>
                            </div>
                            <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-medium {{ $tenant->status === 'active' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200' : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-200' }}">
                                {{ ucfirst($tenant->status) }}
                            </span>
                        </div>
                    @empty
                        <p class="px-5 py-8 text-center text-sm text-zinc-500">Belum ada tenant terdaftar.</p>
                    @endforelse
                </div>
            </section>

            {{-- Disembunyikan sementara untuk presentasi (route & halaman tetap aktif)
            <section class="overflow-hidden rounded-[4px] border border-[#E4DDD2] bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-950">
                <div class="flex items-center justify-between border-b border-zinc-200 px-5 py-4 dark:border-zinc-800">
                    <h2 class="text-lg font-semibold">Aktivitas audit terbaru</h2>
                    <a href="{{ route('admin.audit-logs.index') }}" class="text-sm font-medium text-emerald-700 hover:underline dark:text-emerald-400">
                        Buka log
                    </a>
                </div>
                <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
                    @forelse ($recentAuditLogs as $log)
                        <div class="px-5 py-3.5 text-sm">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono text-xs font-semibold text-emerald-800 dark:text-emerald-300">{{ $log->action }}</span>
                                <span class="text-xs text-zinc-500">{{ $log->created_at?->format('d M Y H:i') }}</span>
                            </div>
                            <p class="mt-1 text-zinc-700 dark:text-zinc-300">{{ $log->description }}</p>
                            <p class="mt-0.5 text-xs text-zinc-500">
                                Oleh: {{ $log->actor?->name ?? 'Sistem' }}
                            </p>
                        </div>
                    @empty
                        <p class="px-5 py-8 text-center text-sm text-zinc-500">Belum ada aktivitas audit tercatat.</p>
                    @endforelse
                </div>
            </section>
            --}}
        </div>
    </main>
</x-layouts::app>
