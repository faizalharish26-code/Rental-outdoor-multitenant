<x-layouts::app :title="'Sewa Langsung (Walk-in) — ' . $tenant->name">
    <main class="mx-auto max-w-5xl space-y-6 p-4 sm:p-8">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#9A4A28]">{{ $tenant->name }}</p>
                <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight text-[#1C1B18]">Catat Sewa Langsung (Walk-in)</h1>
                <p class="mt-1 text-sm text-[#66625A]">
                    Gunakan form kasir ini saat penyewa datang langsung ke toko. Unit fisik langsung dikunci sehingga katalog online tidak bentrok stok.
                </p>
            </div>
            <a
                href="{{ route('tenant.orders.index', $tenant) }}"
                class="inline-flex min-h-10 items-center rounded-[4px] border border-[#D4CBBD] bg-white px-4 py-2 text-sm font-semibold text-[#1C1B18] hover:bg-[#F1ECE3]"
            >
                Kembali ke Pesanan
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

        <form method="POST" action="{{ route('tenant.orders.store', $tenant) }}" class="space-y-6">
            @csrf

            <div class="grid gap-6 lg:grid-cols-12">
                <div class="space-y-6 lg:col-span-8">
                    <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-6 shadow-sm">
                        <h2 class="font-serif text-lg font-bold text-[#1C1B18]">1. Data Penyewa &amp; Jadwal Sewa</h2>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="walk_in_name" class="block text-sm font-semibold text-[#1C1B18]">Nama Penyewa</label>
                                <input
                                    id="walk_in_name"
                                    name="walk_in_name"
                                    type="text"
                                    required
                                    maxlength="150"
                                    value="{{ old('walk_in_name') }}"
                                    placeholder="Nama lengkap sesuai KTP/SIM"
                                    class="mt-1 block min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                                >
                            </div>

                            <div>
                                <label for="walk_in_phone" class="block text-sm font-semibold text-[#1C1B18]">No. HP / WhatsApp</label>
                                <input
                                    id="walk_in_phone"
                                    name="walk_in_phone"
                                    type="tel"
                                    required
                                    maxlength="40"
                                    value="{{ old('walk_in_phone') }}"
                                    placeholder="Contoh: 081234567890"
                                    class="mt-1 block min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                                >
                            </div>

                            <div>
                                <label for="start_date" class="block text-sm font-semibold text-[#1C1B18]">Mulai Sewa (Diambil Sekarang)</label>
                                <input
                                    id="start_date"
                                    name="start_date"
                                    type="datetime-local"
                                    required
                                    value="{{ old('start_date', now()->format('Y-m-d\TH:i')) }}"
                                    class="mt-1 block min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                                >
                            </div>

                            <div>
                                <label for="end_date" class="block text-sm font-semibold text-[#1C1B18]">Rencana Kembali</label>
                                <input
                                    id="end_date"
                                    name="end_date"
                                    type="datetime-local"
                                    required
                                    value="{{ old('end_date', now()->addDay()->format('Y-m-d\TH:i')) }}"
                                    class="mt-1 block min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                                >
                            </div>

                            <div>
                                <label for="walk_in_payment_method" class="block text-sm font-semibold text-[#1C1B18]">Metode Pembayaran di Toko</label>
                                <select
                                    id="walk_in_payment_method"
                                    name="walk_in_payment_method"
                                    required
                                    class="mt-1 block min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                                >
                                    <option value="cash" @selected(old('walk_in_payment_method', 'cash') === 'cash')>Tunai / Cash di Kasir</option>
                                    <option value="qris" @selected(old('walk_in_payment_method') === 'qris')>QRIS Toko</option>
                                    <option value="transfer" @selected(old('walk_in_payment_method') === 'transfer')>Transfer Bank Toko</option>
                                </select>
                            </div>

                            <div>
                                <label for="walk_in_notes" class="block text-sm font-semibold text-[#1C1B18]">Catatan / Jaminan (opsional)</label>
                                <input
                                    id="walk_in_notes"
                                    name="walk_in_notes"
                                    type="text"
                                    maxlength="2000"
                                    value="{{ old('walk_in_notes') }}"
                                    placeholder="Contoh: KTP asli dititipkan di kasir"
                                    class="mt-1 block min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                                >
                            </div>
                        </div>
                    </section>

                    <section class="overflow-hidden rounded-[4px] border border-[#E4DDD2] bg-white shadow-sm">
                        <div class="border-b border-[#E4DDD2] px-6 py-4">
                            <h2 class="font-serif text-lg font-bold text-[#1C1B18]">2. Pilih Perlengkapan yang Disewa</h2>
                            <p class="mt-0.5 text-xs text-[#66625A]">Isi jumlah unit yang diambil penyewa (otomatis dibatasi stok siap disewa).</p>
                        </div>

                        @if ($products->isEmpty())
                            <div class="p-8 text-center text-sm text-[#66625A]">
                                Belum ada produk aktif di toko ini.
                            </div>
                        @else
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-[#E4DDD2] text-sm">
                                    <thead class="bg-[#F1ECE3] text-left text-[#2B3E2F]">
                                        <tr>
                                            <th class="px-5 py-3 font-semibold">Perlengkapan</th>
                                            <th class="px-5 py-3 text-right font-semibold">Tarif / Hari</th>
                                            <th class="px-5 py-3 text-right font-semibold">Stok Siap</th>
                                            <th class="px-5 py-3 font-semibold">Jumlah Sewa</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#E4DDD2]">
                                        @foreach ($products as $product)
                                            @php
                                                $ready = (int) $product->ready_units_count;
                                                $oldQty = (int) old("quantities.{$product->id}", 0);
                                            @endphp
                                            <tr data-walkin-row data-price="{{ (float) $product->rental_price_per_day }}">
                                                <td class="px-5 py-3.5">
                                                    <p class="font-semibold text-[#1C1B18]">{{ $product->name }}</p>
                                                    <p class="text-xs text-[#66625A]">{{ $product->category?->name ?? 'Tanpa kategori' }}</p>
                                                </td>
                                                <td class="whitespace-nowrap px-5 py-3.5 text-right font-medium tabular-nums text-[#1C1B18]">
                                                    Rp {{ number_format((float) $product->rental_price_per_day, 0, ',', '.') }}
                                                </td>
                                                <td class="whitespace-nowrap px-5 py-3.5 text-right tabular-nums">
                                                    @if ($ready > 0)
                                                        <span class="inline-flex items-center whitespace-nowrap rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-900">
                                                            {{ $ready }} unit
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center whitespace-nowrap rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-semibold text-zinc-600">
                                                            Habis
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="px-5 py-3.5">
                                                    <input
                                                        type="number"
                                                        name="quantities[{{ $product->id }}]"
                                                        min="0"
                                                        max="{{ $ready }}"
                                                        value="{{ min($oldQty, $ready) }}"
                                                        @disabled($ready < 1)
                                                        data-walkin-qty
                                                        class="min-h-10 w-24 rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-1.5 text-sm font-semibold tabular-nums text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none disabled:bg-[#FAF8F4] disabled:text-[#9D968A]"
                                                    >
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </section>
                </div>

                <aside class="lg:col-span-4">
                    <section class="sticky top-24 rounded-[4px] border border-[#E4DDD2] bg-white p-6 shadow-sm">
                        <h2 class="font-serif text-lg font-bold text-[#1C1B18]">Ringkasan Kasir Walk-in</h2>

                        <dl class="mt-4 space-y-2.5 border-b border-[#E4DDD2] pb-4 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-[#66625A]">Durasi sewa</dt>
                                <dd id="walkin_days_label" class="font-semibold tabular-nums text-[#1C1B18]">1 hari</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-[#66625A]">Total unit dipilih</dt>
                                <dd id="walkin_units_label" class="font-semibold tabular-nums text-[#1C1B18]">0 unit</dd>
                            </div>
                        </dl>

                        <div class="mt-4">
                            <p class="text-xs font-semibold uppercase text-[#66625A]">Total Tagihan Kasir</p>
                            <p id="walkin_total_label" class="mt-1 text-2xl font-bold tabular-nums text-[#2B3E2F]">Rp 0</p>
                            <p class="mt-1 text-xs text-[#66625A]">
                                Dicatat langsung berstatus <strong>Lunas (Bayar di Toko)</strong> &amp; <strong>Fulfilled</strong>. Tidak masuk saldo pencairan online.
                            </p>
                        </div>

                        <button
                            type="submit"
                            class="mt-6 min-h-11 w-full cursor-pointer rounded-[4px] bg-[#2B3E2F] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1F2E22]"
                        >
                            Simpan Sewa Langsung
                        </button>
                    </section>
                </aside>
            </div>
        </form>

        <script>
            (function () {
                const startInput = document.getElementById('start_date');
                const endInput = document.getElementById('end_date');
                const daysEl = document.getElementById('walkin_days_label');
                const unitsEl = document.getElementById('walkin_units_label');
                const totalEl = document.getElementById('walkin_total_label');
                const rows = document.querySelectorAll('[data-walkin-row]');

                function formatRp(num) {
                    return 'Rp ' + Math.round(num).toLocaleString('id-ID');
                }

                function computeDays() {
                    if (!startInput || !endInput || !startInput.value || !endInput.value) return 1;
                    const s = new Date(startInput.value);
                    const e = new Date(endInput.value);
                    const diffMs = e.getTime() - s.getTime();
                    if (Number.isNaN(diffMs) || diffMs <= 0) return 1;
                    return Math.max(1, Math.ceil(diffMs / (1000 * 60 * 60 * 24)));
                }

                function recalculate() {
                    const days = computeDays();
                    let totalUnits = 0;
                    let totalAmount = 0;

                    rows.forEach(function (row) {
                        const price = parseFloat(row.getAttribute('data-price') || '0');
                        const qtyInput = row.querySelector('[data-walkin-qty]');
                        if (!qtyInput || qtyInput.disabled) return;
                        const qty = Math.max(0, parseInt(qtyInput.value || '0', 10) || 0);
                        totalUnits += qty;
                        totalAmount += price * qty * days;
                    });

                    if (daysEl) daysEl.textContent = days + ' hari';
                    if (unitsEl) unitsEl.textContent = totalUnits + ' unit';
                    if (totalEl) totalEl.textContent = formatRp(totalAmount);
                }

                if (startInput) startInput.addEventListener('change', recalculate);
                if (endInput) endInput.addEventListener('change', recalculate);
                document.querySelectorAll('[data-walkin-qty]').forEach(function (input) {
                    input.addEventListener('input', recalculate);
                });

                recalculate();
            })();
        </script>
    </main>
</x-layouts::app>
