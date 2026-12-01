<x-layouts::app :title="'Stok Opname — ' . $tenant->name">
    <main class="mx-auto max-w-6xl space-y-6 p-4 sm:p-8">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#9A4A28]">{{ $tenant->name }}</p>
                <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight text-[#1C1B18]">Stok Opname</h1>
                <p class="mt-1 text-sm text-[#66625A]">
                    Bandingkan jumlah stok di sistem dengan hasil hitung fisik di gudang dan simpan berita acara audit stok.
                </p>
            </div>

            @if ($canCreate)
                <a
                    href="{{ route('tenant.stock-opname.create', $tenant) }}"
                    class="inline-flex min-h-11 items-center rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-sm font-semibold text-white hover:bg-[#1F2E22]"
                >
                    + Mulai Stok Opname
                </a>
            @endif
        </header>

        @if (session('success'))
            <div role="status" class="rounded-[4px] border border-emerald-200 bg-[#F1ECE3] p-4 text-sm font-medium text-[#2B3E2F]">
                {{ session('success') }}
            </div>
        @endif

        <section class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#66625A]">Total Sesi Opname</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-[#2B3E2F]">{{ $totalSessions }} dokumen</p>
            </div>
            <div class="rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#66625A]">Opname Terakhir</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-[#1C1B18]">
                    {{ $lastOpname ? $lastOpname->opname_date->format('d M Y') : 'Belum ada' }}
                </p>
            </div>
            <div class="rounded-[4px] border border-[#E4DDD2] bg-[#F1ECE3] p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#2B3E2F]">Status Terakhir</p>
                <p class="mt-2 text-2xl font-bold text-[#2B3E2F]">
                    @if (! $lastOpname)
                        -
                    @elseif ($lastOpname->total_discrepancy_items === 0)
                        Semua Sesuai
                    @else
                        {{ $lastOpname->total_discrepancy_items }} Produk Selisih
                    @endif
                </p>
            </div>
        </section>

        <section class="overflow-hidden rounded-[4px] border border-[#E4DDD2] bg-white shadow-sm">
            <div class="border-b border-[#E4DDD2] px-5 py-4">
                <h2 class="text-base font-bold text-[#1C1B18]">Riwayat Berita Acara Stok Opname</h2>
            </div>

            @if ($opnames->isEmpty())
                <div class="p-10 text-center text-sm text-[#66625A]">
                    Belum ada riwayat stok opname. Klik <strong>+ Mulai Stok Opname</strong> untuk melakukan pemeriksaan stok fisik pertama.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E4DDD2] text-sm">
                        <thead class="bg-[#F1ECE3] text-left text-[#2B3E2F]">
                            <tr>
                                <th class="px-5 py-3 font-semibold">No. Dokumen</th>
                                <th class="px-5 py-3 font-semibold">Tanggal Opname</th>
                                <th class="px-5 py-3 font-semibold">Petugas</th>
                                <th class="px-5 py-3 text-right font-semibold">Produk Diperiksa</th>
                                <th class="px-5 py-3 font-semibold">Hasil</th>
                                <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4DDD2]">
                            @foreach ($opnames as $opname)
                                <tr>
                                    <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs font-semibold text-[#1C1B18]">
                                        {{ $opname->reference_code }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 tabular-nums text-[#1C1B18]">
                                        {{ $opname->opname_date->format('d M Y') }}
                                    </td>
                                    <td class="px-5 py-3.5 text-[#66625A]">
                                        {{ $opname->user?->name ?? 'Admin Toko' }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums text-[#1C1B18]">
                                        {{ $opname->total_products }} produk
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5">
                                        @if ($opname->total_discrepancy_items === 0)
                                            <span class="inline-flex items-center whitespace-nowrap rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-900">
                                                Sesuai
                                            </span>
                                        @else
                                            <span class="inline-flex items-center whitespace-nowrap rounded-full bg-[#FDF6EE] px-2.5 py-0.5 text-xs font-semibold text-[#9A4A28]">
                                                {{ $opname->total_discrepancy_items }} selisih
                                            </span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                        <a
                                            href="{{ route('tenant.stock-opname.show', [$tenant, $opname]) }}"
                                            class="font-semibold text-[#2B3E2F] underline hover:text-[#1F2E22]"
                                        >
                                            Lihat Berita Acara
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-4">{{ $opnames->links() }}</div>
            @endif
        </section>
    </main>
</x-layouts::app>
