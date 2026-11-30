<x-customer title="Keranjang Sewa — RentalOutdoor">
    <div class="mx-auto max-w-[1280px] space-y-8 px-5 py-12 sm:px-8 lg:px-12">
        <header class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E4DDD2] pb-6">
            <div>
                <h1 class="font-serif text-3xl font-normal tracking-[-0.02em] text-[#1C1B18] sm:text-4xl">
                    Keranjang sewa
                </h1>
                <p class="mt-1.5 text-sm text-[#66625A]">
                    Periksa daftar perlengkapan dan jumlah unit sebelum mengatur jadwal final di checkout.
                </p>
            </div>
            @if ($cartTenant)
                <a
                    href="{{ route('customer.catalog.index', $cartTenant) }}"
                    class="rounded-[4px] border border-[#D4CBBD] bg-white px-4 py-2 text-xs font-medium text-[#1C1B18] transition-colors hover:border-[#2B3E2F] hover:text-[#2B3E2F]"
                >
                    + Tambah alat dari {{ $cartTenant->name }}
                </a>
            @else
                <a
                    href="{{ route('stores.index') }}"
                    class="rounded-[4px] border border-[#D4CBBD] bg-white px-4 py-2 text-xs font-medium text-[#1C1B18] transition-colors hover:border-[#2B3E2F] hover:text-[#2B3E2F]"
                >
                    Lihat toko &rarr;
                </a>
            @endif
        </header>

        @if (session('error'))
            <div role="alert" class="rounded-[4px] border border-[#9A4A28]/40 bg-[#FDF6EE] p-4 text-sm text-[#9A4A28]">
                {{ session('error') }}
            </div>
        @endif

        @if (session('success'))
            <div role="status" class="rounded-[4px] border border-[#2B3E2F]/25 bg-white p-4 text-sm text-[#1C1B18]">
                {{ session('success') }}
            </div>
        @endif

        @if (empty($cart['items']))
            <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-12 text-center">
                <h2 class="font-serif text-2xl font-normal text-[#1C1B18]">Keranjang sewa masih kosong</h2>
                <p class="mt-2 text-sm text-[#66625A]">Pilih toko terdekat lalu tambahkan perlengkapan yang kamu butuhkan.</p>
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
            @if ($cartTenant)
                <section class="flex flex-wrap items-center justify-between gap-4 rounded-[4px] border border-[#E4DDD2] bg-white px-5 py-4">
                    <div>
                        <p class="text-xs text-[#66625A]">Toko penyewaan</p>
                        <h2 class="mt-0.5 font-serif text-xl font-medium text-[#1C1B18]">{{ $cartTenant->name }}</h2>
                        @if ($cartTenant->address)
                            <p class="text-xs text-[#66625A]">{{ $cartTenant->address }}</p>
                        @endif
                    </div>
                    <a
                        href="{{ route('customer.catalog.index', $cartTenant) }}"
                        class="text-xs font-medium text-[#2B3E2F] underline underline-offset-4"
                    >
                        Katalog toko &rarr;
                    </a>
                </section>
            @endif

            <section class="rounded-[4px] border border-[#E4DDD2] bg-white">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E4DDD2] text-sm">
                        <thead class="bg-[#FAF8F4] text-left text-xs font-medium text-[#66625A]">
                            <tr>
                                <th class="px-5 py-3.5">Perlengkapan</th>
                                <th class="px-5 py-3.5">Durasi awal</th>
                                <th class="px-5 py-3.5">Harga / hari</th>
                                <th class="px-5 py-3.5">Jumlah</th>
                                <th class="px-5 py-3.5">Subtotal</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4DDD2]">
                            @foreach ($cart['items'] as $lineKey => $item)
                                @php
                                    $maxStock = (int) (($stockByProduct ?? collect())->get((int) ($item['product_id'] ?? 0)) ?? 0);
                                @endphp
                                <tr>
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-[#1C1B18]">{{ $item['name'] }}</p>
                                        <p class="mt-0.5 text-xs text-[#66625A]">Tersedia {{ $maxStock }} unit</p>
                                    </td>
                                    <td class="px-5 py-4 text-[#66625A]">{{ $item['days'] }} hari</td>
                                    <td class="px-5 py-4 tabular-nums text-[#1C1B18]">Rp {{ number_format((float) $item['daily_price'], 0, ',', '.') }}</td>
                                    <td class="px-5 py-4">
                                        <div class="inline-flex items-center rounded-[4px] border border-[#D4CBBD]">
                                            <form action="{{ route('rental.cart.update', $lineKey) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="quantity" value="{{ max(0, (int) $item['quantity'] - 1) }}">
                                                <button
                                                    type="submit"
                                                    aria-label="Kurangi jumlah {{ $item['name'] }}"
                                                    class="flex h-8 w-8 cursor-pointer items-center justify-center bg-[#FAF8F4] text-sm text-[#1C1B18] hover:bg-[#F1ECE3]"
                                                >
                                                    &minus;
                                                </button>
                                            </form>
                                            <span class="min-w-9 border-x border-[#D4CBBD] text-center text-xs font-semibold tabular-nums text-[#1C1B18]">{{ $item['quantity'] }}</span>
                                            <form action="{{ route('rental.cart.update', $lineKey) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="quantity" value="{{ (int) $item['quantity'] + 1 }}">
                                                <button
                                                    type="submit"
                                                    @disabled((int) $item['quantity'] >= $maxStock)
                                                    aria-label="Tambah jumlah {{ $item['name'] }}"
                                                    class="flex h-8 w-8 cursor-pointer items-center justify-center bg-[#FAF8F4] text-sm text-[#1C1B18] hover:bg-[#F1ECE3] disabled:cursor-not-allowed disabled:opacity-35"
                                                >
                                                    +
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 font-medium tabular-nums text-[#1C1B18]">Rp {{ number_format((float) $item['subtotal'], 0, ',', '.') }}</td>
                                    <td class="px-5 py-4 text-right">
                                        <form action="{{ route('rental.cart.remove', $lineKey) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cursor-pointer text-xs text-[#9A4A28] hover:underline">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="flex flex-wrap items-center justify-between gap-6 rounded-[4px] border border-[#E4DDD2] bg-white p-6">
                <div>
                    <p class="text-xs text-[#66625A]">Total {{ $summary['total_items'] }} unit dipilih</p>
                    <p class="mt-1 text-2xl font-semibold tabular-nums text-[#1C1B18]">
                        Rp {{ number_format((float) $summary['total_amount'], 0, ',', '.') }}
                    </p>
                    <p class="mt-1 text-xs text-[#66625A]">Jadwal ambil &amp; pengembalian final bisa diatur pada langkah Checkout.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <form action="{{ route('rental.cart.clear') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="cursor-pointer rounded-[4px] border border-[#D4CBBD] px-4 py-2.5 text-sm text-[#66625A] hover:border-[#1C1B18] hover:text-[#1C1B18]">
                            Kosongkan keranjang
                        </button>
                    </form>
                    <a
                        href="{{ route('checkout') }}"
                        class="rounded-[4px] bg-[#2B3E2F] px-6 py-2.5 text-sm font-medium text-white hover:bg-[#1F2E22]"
                    >
                        Lanjut ke checkout &rarr;
                    </a>
                </div>
            </section>
        @endif
    </div>
</x-customer>
