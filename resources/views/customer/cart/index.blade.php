<x-customer title="Keranjang Sewa — RentalOutdoor">
    <main class="mx-auto max-w-5xl space-y-6 p-4 sm:p-8">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#B45309]">Area pelanggan</p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#18231D]">Keranjang Sewa</h1>
                <p class="mt-1 text-sm text-[#58665E]">Periksa alat dan durasi sewa sebelum melanjutkan ke checkout.</p>
            </div>
            <a
                href="{{ route('customer.catalog.all') }}"
                class="rounded-lg bg-[#E7EFE7] px-4 py-2 text-sm font-semibold text-[#1F4D3A] hover:bg-[#d7e5d7]"
            >
                Jelajahi katalog
            </a>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-[#E7EFE7] p-4 text-sm font-medium text-[#1F4D3A]">
                {{ session('success') }}
            </div>
        @endif

        @if (empty($cart['items']))
            <section class="rounded-2xl border border-dashed border-[#C8D3C9] bg-white p-10 text-center shadow-sm">
                <h2 class="text-xl font-bold text-[#18231D]">Keranjang sewa masih kosong</h2>
                <p class="mt-2 text-sm text-[#58665E]">Pilih perlengkapan outdoor dari toko pilihanmu untuk mulai menyewa.</p>
                <a
                    href="{{ route('customer.catalog.all') }}"
                    class="mt-5 inline-flex rounded-lg bg-[#1F4D3A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#173b2c]"
                >
                    Lihat Katalog Alat
                </a>
            </section>
        @else
            <section class="overflow-hidden rounded-2xl border border-[#DCE3DB] bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#DCE3DB] text-sm">
                        <thead class="bg-[#E7EFE7] text-left text-[#1F4D3A]">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Alat</th>
                                <th class="px-5 py-3 font-semibold">Tanggal Sewa</th>
                                <th class="px-5 py-3 font-semibold">Durasi</th>
                                <th class="px-5 py-3 font-semibold">Jumlah</th>
                                <th class="px-5 py-3 font-semibold">Harga / Hari</th>
                                <th class="px-5 py-3 font-semibold">Subtotal</th>
                                <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DCE3DB]">
                            @foreach ($cart['items'] as $lineKey => $item)
                                <tr>
                                    <td class="px-5 py-3.5 font-semibold text-[#18231D]">{{ $item['name'] }}</td>
                                    <td class="px-5 py-3.5 text-[#58665E]">{{ $item['start_date'] }} s/d {{ $item['end_date'] }}</td>
                                    <td class="px-5 py-3.5">{{ $item['days'] }} hari</td>
                                    <td class="px-5 py-3.5">{{ $item['quantity'] }}</td>
                                    <td class="px-5 py-3.5">Rp {{ number_format((float) $item['daily_price'], 0, ',', '.') }}</td>
                                    <td class="px-5 py-3.5 font-semibold text-[#1F4D3A]">Rp {{ number_format((float) $item['subtotal'], 0, ',', '.') }}</td>
                                    <td class="px-5 py-3.5 text-right">
                                        <form action="{{ route('rental.cart.remove', $lineKey) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-lg border border-red-200 bg-[#FCEDEE] px-3 py-1.5 text-xs font-semibold text-[#A32D35] hover:bg-red-100">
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

            <section class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-[#DCE3DB] bg-white p-6 shadow-sm">
                <div>
                    <p class="text-sm text-[#58665E]">Total item: <strong class="text-[#18231D]">{{ $summary['total_items'] }}</strong></p>
                    <p class="mt-1 text-2xl font-bold text-[#1F4D3A]">
                        Estimasi Sewa: Rp {{ number_format((float) $summary['total_amount'], 0, ',', '.') }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <form action="{{ route('rental.cart.clear') }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-[#DCE3DB] px-4 py-2.5 text-sm font-semibold text-[#58665E] hover:bg-[#F5F1E8]">
                            Kosongkan Keranjang
                        </button>
                    </form>
                    <a
                        href="{{ route('checkout') }}"
                        class="rounded-lg bg-[#1F4D3A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#173b2c]"
                    >
                        Lanjut ke Checkout
                    </a>
                </div>
            </section>
        @endif
    </main>
</x-customer>
