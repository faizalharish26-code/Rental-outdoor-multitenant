<div class="mx-auto max-w-[1280px] space-y-8 px-5 py-12 sm:px-8 lg:px-12">
    <header class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E4DDD2] pb-6">
        <div>
            <h1 class="font-serif text-3xl font-normal tracking-[-0.02em] text-[#1C1B18] sm:text-4xl">
                Checkout penyewaan
            </h1>
            <p class="mt-1.5 text-sm text-[#66625A]">
                Atur jadwal ambil, jadwal kembali, dan jumlah unit sebelum melanjutkan pembayaran DP 50%.
            </p>
        </div>

        @if ($selectedTenant)
            <a
                href="{{ route('customer.catalog.index', $selectedTenant) }}"
                class="rounded-[4px] border border-[#D4CBBD] bg-white px-4 py-2 text-xs font-medium text-[#1C1B18] hover:border-[#2B3E2F] hover:text-[#2B3E2F]"
            >
                &larr; Kembali ke {{ $selectedTenant->name }}
            </a>
        @endif
    </header>

    @if (session()->has('message'))
        <div role="status" class="rounded-[4px] border border-[#2B3E2F]/25 bg-white p-4 text-sm text-[#1C1B18]">
            {{ session('message') }}
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="rounded-[4px] border border-[#9A4A28]/40 bg-[#FDF6EE] p-4 text-sm text-[#9A4A28]">
            <p class="font-medium">Pesanan belum dapat diproses:</p>
            <ul class="mt-1.5 list-inside list-disc space-y-0.5 text-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (! $selectedTenant)
        <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-12 text-center">
            <h2 class="font-serif text-2xl font-normal text-[#1C1B18]">Belum ada perlengkapan dipilih</h2>
            <p class="mx-auto mt-2 max-w-lg text-sm text-[#66625A]">
                Buka salah satu toko terlebih dahulu, klik <strong>+ Keranjang</strong> pada alat yang ingin disewa, lalu kembali ke halaman checkout ini.
            </p>
            <div class="mt-6 flex flex-wrap justify-center gap-3">
                <a
                    href="{{ route('stores.index') }}"
                    class="rounded-[4px] bg-[#2B3E2F] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#1F2E22]"
                >
                    Pilih toko
                </a>
                <a
                    href="{{ route('customer.catalog.all') }}"
                    class="rounded-[4px] border border-[#D4CBBD] bg-white px-5 py-2.5 text-sm text-[#1C1B18] hover:border-[#1C1B18]"
                >
                    Lihat katalog alat
                </a>
            </div>
        </section>
    @else
        <div class="grid gap-8 lg:grid-cols-12">
            {{-- Kolom Kiri (8 kolom) --}}
            <div class="space-y-6 lg:col-span-8">
                {{-- Toko Rental Terkunci + Jadwal --}}
                <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#E4DDD2] pb-5">
                        <div>
                            <p class="text-xs text-[#66625A]">Toko penyewaan</p>
                            <h2 class="mt-0.5 font-serif text-2xl font-medium text-[#1C1B18]">{{ $selectedTenant->name }}</h2>
                            @if ($selectedTenant->address)
                                <p class="text-xs text-[#66625A]">{{ $selectedTenant->address }}</p>
                            @endif
                        </div>
                        <a
                            href="{{ route('customer.catalog.index', $selectedTenant) }}"
                            class="text-xs font-medium text-[#2B3E2F] underline underline-offset-4"
                        >
                            + Tambah alat lain
                        </a>
                    </div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="start_date" class="mb-1.5 block text-xs font-medium text-[#66625A]">
                                Mulai sewa (ambil di toko)
                            </label>
                            <input
                                id="start_date"
                                type="datetime-local"
                                wire:model.live="start_date"
                                class="min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3.5 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:bg-white focus:outline-none"
                            >
                            @error('start_date')
                                <p class="mt-1 text-xs text-[#9A4A28]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="end_date" class="mb-1.5 block text-xs font-medium text-[#66625A]">
                                Selesai sewa (kembali ke toko)
                            </label>
                            <input
                                id="end_date"
                                type="datetime-local"
                                wire:model.live="end_date"
                                class="min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3.5 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:bg-white focus:outline-none"
                            >
                            @error('end_date')
                                <p class="mt-1 text-xs text-[#9A4A28]">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="phone" class="mb-1.5 block text-xs font-medium text-[#66625A]">
                                Nomor HP / WhatsApp aktif
                            </label>
                            <input
                                id="phone"
                                type="tel"
                                wire:model="phone"
                                required
                                placeholder="Contoh: 0812-3456-7890"
                                class="min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3.5 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:bg-white focus:outline-none"
                            >
                            <p class="mt-1 text-xs text-[#66625A]">
                                Digunakan toko untuk konfirmasi pengambilan dan pengembalian alat.
                            </p>
                            @error('phone')
                                <p class="mt-1 text-xs text-[#9A4A28]">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- Daftar Perlengkapan --}}
                <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-6">
                    <div class="flex items-center justify-between border-b border-[#E4DDD2] pb-4">
                        <h2 class="font-serif text-xl font-medium text-[#1C1B18]">
                            Daftar perlengkapan disewa
                        </h2>
                        <span class="text-xs text-[#66625A]">
                            {{ count($items) }} jenis alat
                        </span>
                    </div>

                    @if (empty($items))
                        <p class="mt-4 rounded-[4px] border border-dashed border-[#D4CBBD] bg-[#FAF8F4] p-6 text-center text-sm text-[#66625A]">
                            Belum ada produk yang dipilih. Tambahkan perlengkapan dari daftar di bawah atau kembali ke katalog toko.
                        </p>
                    @else
                        <div class="divide-y divide-[#E4DDD2]">
                            @foreach ($items as $index => $item)
                                @php
                                    $selectedProduct = $selectedProducts->get((int) $item['product_id']);
                                    $qty = max(1, (int) ($item['quantity'] ?? 1));
                                    $lineSubtotal = $selectedProduct
                                        ? (float) $selectedProduct->rental_price_per_day * $qty * $rentalDays
                                        : 0;
                                @endphp

                                @if ($selectedProduct)
                                    <div
                                        wire:key="checkout-item-{{ $item['product_id'] }}"
                                        class="flex flex-wrap items-center justify-between gap-4 py-4"
                                    >
                                        <div class="min-w-[200px] flex-1">
                                            <p class="text-sm font-medium text-[#1C1B18]">
                                                {{ $selectedProduct->name }}
                                            </p>
                                            <p class="mt-0.5 text-xs text-[#66625A]">
                                                <span class="tabular-nums">Rp {{ number_format((float) $selectedProduct->rental_price_per_day, 0, ',', '.') }} / hari</span>
                                                <span class="px-1">&middot;</span>
                                                <span class="{{ $selectedProduct->ready_units_count >= $qty ? 'text-[#2B3E2F]' : 'font-medium text-[#9A4A28]' }}">
                                                    {{ $selectedProduct->ready_units_count }} unit tersedia
                                                </span>
                                            </p>
                                        </div>

                                        <div class="flex items-center gap-4">
                                            <div class="inline-flex items-center rounded-[4px] border border-[#D4CBBD]">
                                                <button
                                                    type="button"
                                                    wire:click="decrementItem({{ $index }})"
                                                    aria-label="Kurangi unit {{ $selectedProduct->name }}"
                                                    class="flex h-9 w-9 cursor-pointer items-center justify-center bg-[#FAF8F4] text-sm text-[#1C1B18] hover:bg-[#F1ECE3]"
                                                >
                                                    &minus;
                                                </button>
                                                <input
                                                    id="quantity-{{ $index }}"
                                                    type="number"
                                                    min="1"
                                                    max="{{ max(1, (int) $selectedProduct->ready_units_count) }}"
                                                    aria-label="Jumlah unit {{ $selectedProduct->name }}"
                                                    wire:model.live="items.{{ $index }}.quantity"
                                                    class="h-9 w-12 border-x border-[#D4CBBD] bg-white text-center text-xs font-semibold tabular-nums text-[#1C1B18] focus:outline-none"
                                                >
                                                <button
                                                    type="button"
                                                    wire:click="incrementItem({{ $index }})"
                                                    @disabled($qty >= (int) $selectedProduct->ready_units_count)
                                                    aria-label="Tambah unit {{ $selectedProduct->name }}"
                                                    class="flex h-9 w-9 cursor-pointer items-center justify-center bg-[#FAF8F4] text-sm text-[#1C1B18] hover:bg-[#F1ECE3] disabled:cursor-not-allowed disabled:opacity-35"
                                                >
                                                    +
                                                </button>
                                            </div>

                                            <p class="min-w-[105px] text-right text-sm font-medium tabular-nums text-[#1C1B18]">
                                                Rp {{ number_format($lineSubtotal, 0, ',', '.') }}
                                            </p>

                                            <button
                                                type="button"
                                                wire:click="removeProduct({{ $item['product_id'] }})"
                                                class="cursor-pointer text-xs text-[#9A4A28] hover:underline"
                                            >
                                                Hapus
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </section>

                {{-- Opsional: Tambah cepat alat lain dari toko yang sama --}}
                @php
                    $selectedIdsList = collect($items)->pluck('product_id')->map(fn ($id) => (int) $id)->all();
                    $otherStoreProducts = $products->reject(fn ($p) => in_array((int) $p->id, $selectedIdsList, true));
                @endphp

                @if ($otherStoreProducts->isNotEmpty())
                    <details class="group rounded-[4px] border border-[#E4DDD2] bg-white p-5">
                        <summary class="flex cursor-pointer list-none items-center justify-between text-sm font-medium text-[#2B3E2F]">
                            <span>+ Tambah perlengkapan lain dari {{ $selectedTenant->name }} ({{ $otherStoreProducts->count() }})</span>
                            <span class="text-xs text-[#66625A] transition-transform group-open:rotate-180">&#9662;</span>
                        </summary>
                        <div class="mt-4 divide-y divide-[#E4DDD2] border-t border-[#E4DDD2] pt-2">
                            @foreach ($otherStoreProducts as $product)
                                <div class="flex flex-wrap items-center justify-between gap-3 py-3">
                                    <div>
                                        <p class="text-sm font-medium text-[#1C1B18]">{{ $product->name }}</p>
                                        <p class="text-xs text-[#66625A]">
                                            <span class="tabular-nums">Rp {{ number_format((float) $product->rental_price_per_day, 0, ',', '.') }} / hari</span>
                                            &middot; {{ $product->ready_units_count }} unit siap
                                        </p>
                                    </div>
                                    <button
                                        type="button"
                                        wire:click="addProduct({{ $product->id }})"
                                        @disabled($product->ready_units_count < 1)
                                        class="cursor-pointer rounded-[4px] border border-[#2B3E2F] bg-white px-3.5 py-1.5 text-xs font-medium text-[#2B3E2F] hover:bg-[#2B3E2F] hover:text-white disabled:cursor-not-allowed disabled:border-[#E4DDD2] disabled:text-[#9D968A]"
                                    >
                                        + Tambah
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    </details>
                @endif
            </div>

            {{-- Kolom Kanan (4 kolom): Ringkasan Pembayaran --}}
            <aside class="lg:col-span-4">
                <section class="sticky top-24 rounded-[4px] border border-[#E4DDD2] bg-white p-6">
                    <h2 class="font-serif text-xl font-medium text-[#1C1B18]">
                        Ringkasan pembayaran
                    </h2>

                    <dl class="mt-5 space-y-3 border-b border-[#E4DDD2] pb-5 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-[#66625A]">Toko Rental</dt>
                            <dd class="font-medium text-[#1C1B18]">{{ $selectedTenant->name }}</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-[#66625A]">Durasi sewa</dt>
                            <dd class="font-medium tabular-nums text-[#1C1B18]">{{ $rentalDays }} hari</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-[#66625A]">Total biaya sewa</dt>
                            <dd class="font-semibold tabular-nums text-[#1C1B18]">Rp {{ number_format($estimatedTotal, 0, ',', '.') }}</dd>
                        </div>
                    </dl>

                    <div class="mt-5 rounded-[4px] bg-[#FAF8F4] p-4">
                        <p class="text-xs font-medium text-[#2B3E2F]">DP 50% dibayar sekarang</p>
                        <p class="mt-1 text-2xl font-semibold tabular-nums text-[#1C1B18]">
                            Rp {{ number_format($estimatedDeposit, 0, ',', '.') }}
                        </p>
                        <p class="mt-1.5 text-xs leading-relaxed text-[#66625A]">
                            Sisa pelunasan dibayarkan saat pengambilan perlengkapan di toko.
                        </p>
                    </div>

                    <button
                        type="button"
                        wire:click="submitOrder"
                        wire:loading.attr="disabled"
                        @disabled(empty($items))
                        class="mt-5 flex min-h-12 w-full cursor-pointer items-center justify-center rounded-[4px] bg-[#2B3E2F] px-5 py-3 text-sm font-medium text-white transition-colors hover:bg-[#1F2E22] disabled:cursor-not-allowed disabled:bg-[#E4DDD2] disabled:text-[#9D968A]"
                    >
                        <span wire:loading.remove wire:target="submitOrder">Buat pesanan &amp; bayar DP</span>
                        <span wire:loading wire:target="submitOrder">Memproses pesanan...</span>
                    </button>
                </section>
            </aside>
        </div>
    @endif
</div>
