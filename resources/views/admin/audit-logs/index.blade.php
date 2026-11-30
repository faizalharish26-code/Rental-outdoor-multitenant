<x-layouts::app title="Log audit platform">
    <main class="mx-auto max-w-6xl space-y-6 p-4 sm:p-8">
        <header>
            <p class="text-sm font-semibold text-amber-800 dark:text-amber-300">
                Super Admin Platform
            </p>
            <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight">
                Log audit
            </h1>
            <p class="mt-2 text-zinc-600 dark:text-zinc-300">
                Rekam jejak aktivitas administratif lintas platform (append-only).
            </p>
        </header>

        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="flex flex-wrap gap-3">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari deskripsi, aksi, aktor, atau nama tenant..."
                class="min-w-[240px] flex-1 rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
            >
            <select
                name="action"
                class="rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
            >
                <option value="">Semua aksi</option>
                @foreach ($availableActions as $actionOption)
                    <option value="{{ $actionOption }}" @selected($selectedAction === $actionOption)>
                        {{ $actionOption }}
                    </option>
                @endforeach
            </select>
            <button
                type="submit"
                class="rounded-[4px] border border-zinc-300 px-4 py-2 text-sm font-medium hover:bg-zinc-100 dark:border-zinc-700 dark:hover:bg-zinc-800"
            >
                Cari
            </button>
        </form>

        <section class="overflow-hidden rounded-[4px] border border-zinc-300 dark:border-zinc-700">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-800">
                    <thead class="bg-zinc-50 text-left dark:bg-zinc-900/50">
                        <tr>
                            <th class="px-5 py-3 font-medium">Waktu</th>
                            <th class="px-5 py-3 font-medium">Aksi</th>
                            <th class="px-5 py-3 font-medium">Aktor</th>
                            <th class="px-5 py-3 font-medium">Tenant</th>
                            <th class="px-5 py-3 font-medium">Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @forelse ($logs as $log)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs text-zinc-500">
                                    {{ $log->created_at?->format('d M Y H:i:s') }}
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs font-semibold text-emerald-800 dark:text-emerald-300">
                                    {{ $log->action }}
                                </td>
                                <td class="px-5 py-3.5">
                                    {{ $log->actor?->name ?? 'Sistem' }}
                                </td>
                                <td class="px-5 py-3.5">
                                    {{ $log->tenant?->name ?? '—' }}
                                </td>
                                <td class="px-5 py-3.5 text-zinc-700 dark:text-zinc-300">
                                    {{ $log->description }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-10 text-center text-zinc-500">
                                    Belum ada aktivitas audit yang cocok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{ $logs->links() }}
    </main>
</x-layouts::app>
