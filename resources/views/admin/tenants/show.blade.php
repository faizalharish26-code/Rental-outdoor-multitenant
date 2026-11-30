<x-layouts::app :title="'Detail tenant — ' . $tenant->name">
    <main class="mx-auto max-w-5xl space-y-6 p-4 sm:p-8">
        <header class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-amber-800 dark:text-amber-300">
                    Super Admin / Detail Tenant
                </p>
                <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight">
                    {{ $tenant->name }}
                </h1>
                <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">
                    /{{ $tenant->slug }} · {{ $tenant->address }}
                </p>
            </div>

            <a
                href="{{ route('admin.tenants.index') }}"
                class="rounded-[4px] border border-zinc-300 px-4 py-2 text-sm font-medium hover:bg-zinc-100 dark:border-zinc-700 dark:hover:bg-zinc-800"
            >
                Kembali ke daftar
            </a>
        </header>

        @if (session('success'))
            <div
                role="status"
                class="rounded-[4px] border border-emerald-300 bg-emerald-50 p-4 text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-100"
            >
                {{ session('success') }}
            </div>
        @endif

        <section class="grid gap-4 sm:grid-cols-4">
            <div class="rounded-[4px] border border-zinc-300 p-4 dark:border-zinc-700">
                <p class="text-xs uppercase text-zinc-500">Status</p>
                <p class="mt-1 text-xl font-bold capitalize">{{ $tenant->status }}</p>
            </div>
            <div class="rounded-[4px] border border-zinc-300 p-4 dark:border-zinc-700">
                <p class="text-xs uppercase text-zinc-500">Produk</p>
                <p class="mt-1 text-xl font-bold">{{ $tenant->products_count }}</p>
            </div>
            <div class="rounded-[4px] border border-zinc-300 p-4 dark:border-zinc-700">
                <p class="text-xs uppercase text-zinc-500">Unit inventaris</p>
                <p class="mt-1 text-xl font-bold">{{ $tenant->inventory_units_count }}</p>
            </div>
            <div class="rounded-[4px] border border-zinc-300 p-4 dark:border-zinc-700">
                <p class="text-xs uppercase text-zinc-500">Pesanan</p>
                <p class="mt-1 text-xl font-bold">{{ $tenant->orders_count }}</p>
            </div>
        </section>

        <section class="rounded-[4px] border border-zinc-300 p-5 sm:p-6 dark:border-zinc-700">
            <h2 class="text-lg font-semibold">Ubah status operasional tenant</h2>
            <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">
                Menonaktifkan atau menangguhkan tenant akan menyembunyikan katalog publiknya dan dicatat ke log audit.
            </p>

            <form
                method="POST"
                action="{{ route('admin.tenants.status', $tenant) }}"
                class="mt-4 grid gap-4 sm:grid-cols-3"
            >
                @csrf
                @method('PATCH')

                <div>
                    <label for="status" class="block text-sm font-medium">Status baru</label>
                    <select
                        id="status"
                        name="status"
                        class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                    >
                        <option value="active" @selected($tenant->status === 'active')>Active</option>
                        <option value="pending" @selected($tenant->status === 'pending')>Pending</option>
                        <option value="inactive" @selected($tenant->status === 'inactive')>Inactive</option>
                        <option value="suspended" @selected($tenant->status === 'suspended')>Suspended</option>
                    </select>
                </div>

                <div class="sm:col-span-2">
                    <label for="reason" class="block text-sm font-medium">Alasan perubahan (opsional)</label>
                    <input
                        id="reason"
                        name="reason"
                        type="text"
                        placeholder="Contoh: Verifikasi selesai / pelanggaran kebijakan"
                        class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                    >
                </div>

                <div class="sm:col-span-3 flex justify-end">
                    <button
                        type="submit"
                        class="rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-sm font-semibold text-white hover:bg-[#2B3E2F]"
                    >
                        Simpan status tenant
                    </button>
                </div>
            </form>
        </section>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-[4px] border border-zinc-300 p-5 dark:border-zinc-700">
                <h2 class="text-lg font-semibold">Anggota staf ({{ $tenant->staff->count() }})</h2>
                <ul class="mt-3 divide-y divide-zinc-200 text-sm dark:divide-zinc-800">
                    @forelse ($tenant->staff as $member)
                        <li class="flex items-center justify-between py-2.5">
                            <div>
                                <p class="font-medium">{{ $member->user?->name ?? '—' }}</p>
                                <p class="text-xs text-zinc-500">{{ $member->user?->email ?? '—' }}</p>
                            </div>
                            <span class="text-xs capitalize text-zinc-600 dark:text-zinc-300">
                                {{ $member->role }} ({{ $member->is_active ? 'Aktif' : 'Nonaktif' }})
                            </span>
                        </li>
                    @empty
                        <li class="py-4 text-zinc-500">Belum ada staf terdaftar.</li>
                    @endforelse
                </ul>
            </section>

            <section class="rounded-[4px] border border-zinc-300 p-5 dark:border-zinc-700">
                <h2 class="text-lg font-semibold">Riwayat audit tenant</h2>
                <ul class="mt-3 divide-y divide-zinc-200 text-sm dark:divide-zinc-800">
                    @forelse ($auditLogs as $log)
                        <li class="py-2.5">
                            <p class="font-mono text-xs font-semibold text-emerald-800 dark:text-emerald-300">{{ $log->action }}</p>
                            <p class="mt-0.5 text-zinc-700 dark:text-zinc-300">{{ $log->description }}</p>
                            <p class="text-xs text-zinc-500">{{ $log->created_at?->format('d M Y H:i') }} · {{ $log->actor?->name ?? 'Sistem' }}</p>
                        </li>
                    @empty
                        <li class="py-4 text-zinc-500">Belum ada log audit untuk tenant ini.</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </main>
</x-layouts::app>
