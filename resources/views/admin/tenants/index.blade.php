<x-layouts::app title="Daftar tenant">
    <main class="mx-auto max-w-6xl space-y-6 p-4 sm:p-8">
        <header class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-amber-800 dark:text-amber-300">
                    Super Admin Platform
                </p>
                <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight">
                    Daftar tenant
                </h1>
                <p class="mt-2 text-zinc-600 dark:text-zinc-300">
                    Kelola seluruh toko outdoor terdaftar beserta status operasionalnya.
                </p>
            </div>

            <a
                href="{{ route('admin.tenants.create') }}"
                class="rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-sm font-semibold text-white hover:bg-[#2B3E2F]"
            >
                + Daftarkan tenant
            </a>
        </header>

        <form method="GET" action="{{ route('admin.tenants.index') }}" class="flex flex-wrap gap-3">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari nama, slug, atau alamat tenant..."
                class="min-w-[240px] flex-1 rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
            >
            <select
                name="status"
                class="rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
            >
                <option value="">Semua status</option>
                <option value="pending" @selected($status === 'pending')>Pending</option>
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="inactive" @selected($status === 'inactive')>Inactive</option>
                <option value="suspended" @selected($status === 'suspended')>Suspended</option>
            </select>
            <button
                type="submit"
                class="rounded-[4px] border border-zinc-300 px-4 py-2 text-sm font-medium hover:bg-zinc-100 dark:border-zinc-700 dark:hover:bg-zinc-800"
            >
                Filter
            </button>
        </form>

        <section class="overflow-hidden rounded-[4px] border border-zinc-300 dark:border-zinc-700">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-800">
                    <thead class="bg-zinc-50 text-left dark:bg-zinc-900/50">
                        <tr>
                            <th class="px-5 py-3 font-medium">Tenant</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 font-medium">Produk</th>
                            <th class="px-5 py-3 font-medium">Pesanan</th>
                            <th class="px-5 py-3 font-medium">Staf</th>
                            <th class="px-5 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @forelse ($tenants as $tenant)
                            <tr>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold">{{ $tenant->name }}</p>
                                    <p class="text-xs text-zinc-500">/{{ $tenant->slug }} · {{ $tenant->address }}</p>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-medium {{ $tenant->status === 'active' ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200' : 'bg-amber-100 text-amber-800 dark:bg-amber-950 dark:text-amber-200' }}">
                                        {{ ucfirst($tenant->status) }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">{{ $tenant->products_count }}</td>
                                <td class="px-5 py-3.5">{{ $tenant->orders_count }}</td>
                                <td class="px-5 py-3.5">{{ $tenant->staff_count }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    <a
                                        href="{{ route('admin.tenants.show', $tenant) }}"
                                        class="rounded-[4px] border border-zinc-300 px-3 py-1.5 text-xs font-medium hover:bg-zinc-100 dark:border-zinc-700 dark:hover:bg-zinc-800"
                                    >
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-8 text-center text-zinc-500">
                                    Tidak ada tenant yang cocok dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{ $tenants->links() }}
    </main>
</x-layouts::app>
