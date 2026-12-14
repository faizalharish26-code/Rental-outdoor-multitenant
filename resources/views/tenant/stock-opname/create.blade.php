<x-layouts::app :title="'Mulai Stok Opname — ' . $tenant->name">
    <main class="mx-auto max-w-6xl space-y-6 p-4 sm:p-8">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#9A4A28]">{{ $tenant->name }}</p>
                <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight text-[#1C1B18]">Input Stok Opname Fisik</h1>
                <p class="mt-1 text-sm text-[#66625A]">
                    Masukkan hasil hitung fisik per produk di gudang. Selisih dihitung otomatis; catatan wajib diisi apabila terdapat selisih.
                </p>
            </div>
            <a
                href="{{ route('tenant.stock-opname.index', $tenant) }}"
                class="inline-flex min-h-10 items-center rounded-[4px] border border-[#D4CBBD] bg-white px-4 py-2 text-sm font-semibold text-[#1C1B18] hover:bg-[#F1ECE3]"
            >
                Kembali ke Riwayat
            </a>
        </header>

        @if ($errors->any())
            <div role="alert" class="rounded-[4px] border border-red-200 bg-[#FDF6EE] p-4 text-sm text-[#9A4A28]">
                <p class="font-semibold">Periksa kembali isian berikut:</p>
                <ul class="mt-1 list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($products->isEmpty())
            <div class="rounded-[4px] border border-dashed border-[#D4CBBD] bg-white p-10 text-center text-sm text-[#66625A]">
                Belum ada produk di toko ini. Tambahkan produk dan unit inventaris terlebih dahulu sebelum melakukan stok opname.
            </div>
        @else
            <form method="POST" action="{{ route('tenant.stock-opname.store', $tenant) }}" class="space-y-6">
                @csrf

                <section class="grid gap-4 rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm sm:grid-cols-3">
                    <div>
                        <label for="opname_date" class="block text-sm font-semibold text-[#1C1B18]">Tanggal Opname</label>
                        <input
                            id="opname_date"
                            name="opname_date"
                            type="date"
                            required
                            value="{{ old('opname_date', now()->format('Y-m-d')) }}"
                            class="mt-1 block min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                        >
                    </div>
                    <div class="sm:col-span-2">
                        <label for="notes" class="block text-sm font-semibold text-[#1C1B18]">Catatan Umum Sesi (opsional)</label>
                        <input
                            id="notes"
                            name="notes"
                            type="text"
                            maxlength="2000"
                            value="{{ old('notes') }}"
                            placeholder="Contoh: Stok opname rutin awal bulan Desember sebelum libur akhir tahun"
                            class="mt-1 block min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                        >
                    </div>
                </section>

                <section class="overflow-hidden rounded-[4px] border border-[#E4DDD2] bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#E4DDD2] text-sm">
                            <thead class="bg-[#F1ECE3] text-left text-[#2B3E2F]">
                                <tr>
                                    <th class="px-5 py-3 font-semibold">Produk</th>
                                    <th class="px-5 py-3 text-right font-semibold">Stok Sistem</th>
                                    <th class="px-5 py-3 font-semibold">Stok Fisik</th>
                                    <th class="px-5 py-3 font-semibold">Selisih</th>
                                    <th class="px-5 py-3 font-semibold">Catatan (wajib jika selisih)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E4DDD2]">
                                @foreach ($products as $product)
                                    @php
                                        $systemQty = (int) $product->total_units_count;
                                        $oldPhysical = (int) old("items.{$product->id}.physical_qty", $systemQty);
                                        $initialDiff = $oldPhysical - $systemQty;
                                    @endphp
                                    <tr data-opname-row data-system-qty="{{ $systemQty }}">
                                        <td class="px-5 py-3.5">
                                            <p class="font-semibold text-[#1C1B18]">{{ $product->name }}</p>
                                            <p class="text-xs text-[#66625A]">
                                                {{ $product->category?->name ?? 'Tanpa kategori' }}
                                                · Siap: {{ $product->available_units_count }}
                                                · Disewa: {{ $product->rented_units_count ?? 0 }}
                                                · Perawatan: {{ $product->maintenance_units_count }}
                                            </p>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3.5 text-right font-semibold tabular-nums text-[#1C1B18]">
                                            {{ $systemQty }} unit
                                        </td>
                                        <td class="px-5 py-3.5">
                                            <input
                                                type="number"
                                                name="items[{{ $product->id }}][physical_qty]"
                                                min="0"
                                                max="10000"
                                                required
                                                value="{{ $oldPhysical }}"
                                                data-physical-input
                                                class="min-h-10 w-24 rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-1.5 text-sm font-semibold tabular-nums text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                                            >
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-3.5">
                                            <span
                                                data-diff-badge
                                                class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-semibold tabular-nums {{ $initialDiff === 0 ? 'bg-green-100 text-green-900' : ($initialDiff < 0 ? 'bg-[#FDF6EE] text-[#9A4A28]' : 'bg-amber-100 text-amber-900') }}"
                                            >
                                                @if ($initialDiff === 0)
                                                    Sesuai (0)
                                                @elseif ($initialDiff < 0)
                                                    Kurang ({{ $initialDiff }})
                                                @else
                                                    Lebih (+{{ $initialDiff }})
                                                @endif
                                            </span>
                                        </td>
                                        <td class="px-5 py-3.5">
                                            <input
                                                type="text"
                                                name="items[{{ $product->id }}][note]"
                                                maxlength="500"
                                                value="{{ old("items.{$product->id}.note") }}"
                                                placeholder="Contoh: 1 unit belum kembali / belum terdaftar"
                                                class="min-h-10 w-full min-w-[220px] rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-1.5 text-xs text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                                            >
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                <div class="flex flex-wrap items-center justify-end gap-3">
                    <a
                        href="{{ route('tenant.stock-opname.index', $tenant) }}"
                        class="inline-flex min-h-11 items-center rounded-[4px] border border-[#D4CBBD] bg-white px-5 py-2 text-sm font-semibold text-[#1C1B18] hover:bg-[#F1ECE3]"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="min-h-11 rounded-[4px] bg-[#2B3E2F] px-6 py-2 text-sm font-semibold text-white hover:bg-[#1F2E22]"
                    >
                        Simpan Berita Acara Stok Opname
                    </button>
                </div>
            </form>

            <script>
                (function () {
                    document.querySelectorAll('[data-opname-row]').forEach(function (row) {
                        const systemQty = parseInt(row.getAttribute('data-system-qty') || '0', 10);
                        const input = row.querySelector('[data-physical-input]');
                        const badge = row.querySelector('[data-diff-badge]');
                        if (!input || !badge) return;

                        input.addEventListener('input', function () {
                            const val = parseInt(input.value || '0', 10);
                            const diff = (Number.isNaN(val) ? 0 : val) - systemQty;

                            badge.classList.remove('bg-green-100', 'text-green-900', 'bg-[#FDF6EE]', 'text-[#9A4A28]', 'bg-amber-100', 'text-amber-900');
                            if (diff === 0) {
                                badge.classList.add('bg-green-100', 'text-green-900');
                                badge.textContent = 'Sesuai (0)';
                            } else if (diff < 0) {
                                badge.classList.add('bg-[#FDF6EE]', 'text-[#9A4A28]');
                                badge.textContent = 'Kurang (' + diff + ')';
                            } else {
                                badge.classList.add('bg-amber-100', 'text-amber-900');
                                badge.textContent = 'Lebih (+' + diff + ')';
                            }
                        });
                    });
                })();
            </script>
        @endif
    </main>
</x-layouts::app>
