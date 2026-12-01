<x-layouts::app :title="'Berita Acara ' . $stockOpname->reference_code">
    <main class="mx-auto max-w-5xl space-y-6 p-4 sm:p-8">
        <header class="flex flex-wrap items-end justify-between gap-4 print:hidden">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#9A4A28]">{{ $tenant->name }}</p>
                <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight text-[#1C1B18]">
                    Berita Acara Stok Opname
                </h1>
                <p class="mt-1 font-mono text-xs text-[#66625A]">{{ $stockOpname->reference_code }}</p>
            </div>
            <div class="flex flex-wrap gap-2.5">
                <button
                    type="button"
                    onclick="window.print()"
                    class="inline-flex min-h-10 cursor-pointer items-center rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-sm font-semibold text-white hover:bg-[#1F2E22]"
                >
                    Cetak Berita Acara
                </button>
                <a
                    href="{{ route('tenant.stock-opname.index', $tenant) }}"
                    class="inline-flex min-h-10 items-center rounded-[4px] border border-[#D4CBBD] bg-white px-4 py-2 text-sm font-semibold text-[#1C1B18] hover:bg-[#F1ECE3]"
                >
                    Kembali
                </a>
            </div>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-[4px] border border-emerald-200 bg-[#F1ECE3] p-4 text-sm font-medium text-[#2B3E2F] print:hidden">
                {{ session('success') }}
            </div>
        @endif

        <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-[#E4DDD2] pb-5">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#9A4A28]">Berita Acara Pemeriksaan Stok Fisik</p>
                    <h2 class="font-serif mt-1 text-2xl font-bold text-[#1C1B18]">{{ $tenant->name }}</h2>
                    <p class="mt-0.5 text-xs text-[#66625A]">{{ $tenant->address }}</p>
                </div>
                <div class="text-left text-xs sm:text-right">
                    <p class="font-mono text-sm font-bold text-[#1C1B18]">{{ $stockOpname->reference_code }}</p>
                    <p class="mt-1 text-[#66625A]">Tanggal: <strong class="text-[#1C1B18]">{{ $stockOpname->opname_date->format('d M Y') }}</strong></p>
                    <p class="text-[#66625A]">Petugas: <strong class="text-[#1C1B18]">{{ $stockOpname->user?->name ?? 'Admin Toko' }}</strong></p>
                </div>
            </div>

            @if ($stockOpname->notes)
                <div class="mt-4 rounded-[4px] bg-[#FAF8F4] px-4 py-3 text-xs text-[#4C4942]">
                    <span class="font-semibold text-[#1C1B18]">Catatan Sesi:</span> {{ $stockOpname->notes }}
                </div>
            @endif

            <div class="mt-5 overflow-x-auto">
                <table class="min-w-full divide-y divide-[#E4DDD2] text-sm">
                    <thead class="bg-[#F1ECE3] text-left text-[#2B3E2F]">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Produk</th>
                            <th class="px-4 py-3 text-right font-semibold">Stok Sistem</th>
                            <th class="px-4 py-3 text-right font-semibold">Stok Fisik</th>
                            <th class="px-4 py-3 font-semibold">Selisih</th>
                            <th class="px-4 py-3 font-semibold">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4DDD2]">
                        @foreach ($stockOpname->items as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-[#1C1B18]">{{ $item->product?->name ?? 'Produk dihapus' }}</p>
                                    <p class="text-xs text-[#66625A]">Siap: {{ $item->available_qty }} · Perawatan: {{ $item->maintenance_qty }}</p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right tabular-nums text-[#1C1B18]">{{ $item->system_qty }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-right font-semibold tabular-nums text-[#1C1B18]">{{ $item->physical_qty }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    @if ($item->discrepancy === 0)
                                        <span class="inline-flex items-center whitespace-nowrap rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-900">
                                            Sesuai (0)
                                        </span>
                                    @elseif ($item->discrepancy < 0)
                                        <span class="inline-flex items-center whitespace-nowrap rounded-full bg-[#FDF6EE] px-2.5 py-0.5 text-xs font-semibold text-[#9A4A28]">
                                            Kurang ({{ $item->discrepancy }})
                                        </span>
                                    @else
                                        <span class="inline-flex items-center whitespace-nowrap rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-900">
                                            Lebih (+{{ $item->discrepancy }})
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-xs text-[#66625A]">{{ $item->note ?: '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</x-layouts::app>
