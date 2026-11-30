<x-customer title="Pesanan Saya — RentalOutdoor">
    @php
        $hasCartItems = ! empty(session('rental_cart.items', []));
    @endphp
    <div class="mx-auto max-w-[1280px] space-y-8 px-5 py-12 sm:px-8 lg:px-12">
        <header class="flex flex-wrap items-end justify-between gap-4 border-b border-[#E4DDD2] pb-6">
            <div>
                <h1 class="font-serif text-3xl font-normal tracking-[-0.02em] text-[#1C1B18] sm:text-4xl">
                    Pesanan saya
                </h1>
                <p class="mt-1.5 text-sm text-[#66625A]">
                    Pantau status pembayaran DP, jadwal pengambilan, dan riwayat penyewaan perlengkapanmu.
                </p>
            </div>

            <a
                href="{{ $hasCartItems ? route('checkout') : route('stores.index') }}"
                class="inline-flex items-center rounded-[4px] bg-[#2B3E2F] px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-[#1F2E22]"
            >
                {{ $hasCartItems ? 'Lanjut ke checkout' : 'Sewa perlengkapan baru' }}
            </a>
        </header>

        @if ($orders->isEmpty())
            <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-12 text-center">
                <h2 class="font-serif text-2xl font-normal text-[#1C1B18]">Belum ada pesanan</h2>
                <p class="mx-auto mt-2 max-w-lg text-sm text-[#66625A]">
                    Pesanan yang kamu buat akan muncul di sini bersama status pembayaran dan periode sewa.
                </p>
                <a
                    href="{{ route('stores.index') }}"
                    class="mt-6 inline-flex items-center rounded-[4px] bg-[#2B3E2F] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#1F2E22]"
                >
                    Mulai menyewa
                </a>
            </section>
        @else
            <section class="space-y-5" aria-label="Daftar pesanan pelanggan">
                @foreach ($orders as $order)
                    @php
                        $statusLabel = match ($order->status) {
                            'pending' => 'Menunggu pembayaran',
                            'paid' => 'DP sudah dibayar',
                            'fulfilled' => 'Sedang disewa',
                            'completed' => 'Selesai',
                            'cancelled' => 'Dibatalkan',
                            default => ucfirst($order->status),
                        };
                    @endphp

                    <article class="rounded-[4px] border border-[#E4DDD2] bg-white p-6">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <p class="text-xs font-medium text-[#9A4A28]">
                                    {{ $order->tenant->name }}
                                </p>
                                <h2 class="mt-1 font-serif text-xl font-medium text-[#1C1B18]">{{ $order->order_number }}</h2>
                                <p class="mt-1 text-xs text-[#66625A]">
                                    Periode sewa:
                                    {{ \Illuminate\Support\Carbon::parse($order->start_date)->format('d/m/Y') }}
                                    &ndash;
                                    {{ \Illuminate\Support\Carbon::parse($order->end_date)->format('d/m/Y') }}
                                </p>
                            </div>

                            <span class="rounded-[4px] border border-[#E4DDD2] bg-[#FAF8F4] px-3 py-1 text-xs font-medium text-[#1C1B18]">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        <dl class="mt-5 grid gap-4 border-t border-[#E4DDD2] pt-4 text-sm sm:grid-cols-3">
                            <div>
                                <dt class="text-xs text-[#66625A]">Total sewa</dt>
                                <dd class="mt-1 font-medium tabular-nums text-[#1C1B18]">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-[#66625A]">DP 50%</dt>
                                <dd class="mt-1 font-medium tabular-nums text-[#1C1B18]">Rp {{ number_format((float) $order->deposit_amount, 0, ',', '.') }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-[#66625A]">Pembayaran</dt>
                                <dd class="mt-1 font-medium text-[#1C1B18]">
                                    {{ $order->payment_status === 'paid' ? 'Sudah dibayar' : ($order->payment_status === 'cancelled' ? 'Dibatalkan' : 'Belum dibayar') }}
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-5 flex flex-wrap gap-3 border-t border-[#E4DDD2] pt-4">
                            <a
                                href="{{ route('customer.orders.show', $order) }}"
                                class="rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-xs font-medium text-white hover:bg-[#1F2E22]"
                            >
                                Detail pesanan
                            </a>
                            @if ($order->status === 'completed')
                                <a
                                    href="{{ route('customer.reviews.create', $order) }}"
                                    class="rounded-[4px] border border-[#2B3E2F] bg-white px-4 py-2 text-xs font-medium text-[#2B3E2F] hover:bg-[#FAF8F4]"
                                >
                                    Beri ulasan
                                </a>
                            @endif
                            @if ($order->payment)
                                <a
                                    href="{{ route('payments.show', $order) }}"
                                    class="rounded-[4px] border border-[#D4CBBD] bg-white px-4 py-2 text-xs font-medium text-[#1C1B18] hover:border-[#2B3E2F] hover:text-[#2B3E2F]"
                                >
                                    Lihat pembayaran dan rincian
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach
            </section>

            {{ $orders->links() }}
        @endif
    </div>
</x-customer>
