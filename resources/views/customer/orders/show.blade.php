<x-customer :title="'Detail Pesanan — ' . $order->order_number">
    <div class="mx-auto max-w-[1140px] space-y-6 px-5 py-12 sm:px-8 lg:px-12">
        <a
            href="{{ route('customer.orders.index') }}"
            class="inline-flex items-center text-xs font-medium text-[#66625A] transition-colors hover:text-[#1C1B18]"
        >
            &larr; Kembali ke pesanan saya
        </a>

        @if (session('success'))
            <div role="status" class="rounded-[4px] border border-[#2B3E2F]/25 bg-white p-4 text-sm text-[#1C1B18]">
                {{ session('success') }}
            </div>
        @endif

        <header class="flex flex-wrap items-start justify-between gap-4 rounded-[4px] border border-[#E4DDD2] bg-white p-6">
            <div>
                <p class="text-xs font-medium text-[#9A4A28]">
                    {{ $order->tenant->name ?? '-' }}
                </p>
                <h1 class="mt-1 font-serif text-3xl font-normal tracking-[-0.02em] text-[#1C1B18]">
                    Detail Pesanan {{ $order->order_number }}
                </h1>
                <p class="mt-1 text-sm text-[#66625A]">
                    Periode: {{ \Illuminate\Support\Carbon::parse($order->start_date)->format('d M Y') }} &ndash; {{ \Illuminate\Support\Carbon::parse($order->end_date)->format('d M Y') }}
                </p>
            </div>
            <span class="rounded-[4px] border border-[#E4DDD2] bg-[#FAF8F4] px-3 py-1 text-xs font-medium uppercase text-[#1C1B18]">
                {{ $order->status }}
            </span>
        </header>

        <section class="rounded-[4px] border border-[#E4DDD2] bg-white">
            <div class="border-b border-[#E4DDD2] px-6 py-4">
                <h2 class="font-serif text-xl font-medium text-[#1C1B18]">Rincian perlengkapan</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#E4DDD2] text-sm">
                    <thead class="bg-[#FAF8F4] text-left text-xs font-medium text-[#66625A]">
                        <tr>
                            <th class="px-6 py-3">Produk</th>
                            <th class="px-6 py-3">Jumlah</th>
                            <th class="px-6 py-3">Tarif / hari</th>
                            <th class="px-6 py-3 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4DDD2]">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="px-6 py-3.5 font-medium text-[#1C1B18]">{{ $item->product->name ?? 'Produk' }}</td>
                                <td class="px-6 py-3.5 tabular-nums">{{ $item->quantity }}</td>
                                <td class="px-6 py-3.5 tabular-nums text-[#66625A]">Rp {{ number_format((float) ($item->price_per_day ?? 0), 0, ',', '.') }}</td>
                                <td class="px-6 py-3.5 text-right font-medium tabular-nums text-[#1C1B18]">Rp {{ number_format((float) ($item->subtotal ?? 0), 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#E4DDD2] bg-[#FAF8F4] px-6 py-4 text-sm">
                <span class="text-[#66625A]">DP 50%: <strong class="tabular-nums text-[#1C1B18]">Rp {{ number_format((float) $order->deposit_amount, 0, ',', '.') }}</strong> ({{ $order->payment_status }})</span>
                <span class="text-lg font-semibold tabular-nums text-[#1C1B18]">Total: Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</span>
            </div>
        </section>

        <section class="flex flex-wrap gap-3">
            @if ($order->payment)
                <a
                    href="{{ route('payments.show', $order) }}"
                    class="rounded-[4px] bg-[#2B3E2F] px-4 py-2.5 text-sm font-medium text-white hover:bg-[#1F2E22]"
                >
                    Lihat pembayaran DP
                </a>
            @endif

            @if ($order->status === 'completed')
                <a
                    href="{{ route('customer.reviews.create', $order) }}"
                    class="rounded-[4px] border border-[#2B3E2F] bg-white px-4 py-2.5 text-sm font-medium text-[#2B3E2F] hover:bg-[#FAF8F4]"
                >
                    Beri ulasan
                </a>
            @endif

            <a
                href="{{ route('customer.disputes.create', $order) }}"
                class="rounded-[4px] border border-[#9A4A28]/40 bg-[#FDF6EE] px-4 py-2.5 text-sm font-medium text-[#9A4A28] hover:bg-[#fae9d7]"
            >
                Laporkan kendala / sengketa
            </a>
        </section>

        @if ($order->reviews->isNotEmpty())
            <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-6">
                <h2 class="font-serif text-xl font-medium text-[#1C1B18]">Ulasan Anda</h2>
                <ul class="mt-3 divide-y divide-[#E4DDD2] text-sm">
                    @foreach ($order->reviews as $review)
                        <li class="py-3">
                            <p class="font-medium text-[#2B3E2F]">Rating: {{ $review->rating }}/5</p>
                            @if ($review->comment)
                                <p class="mt-1 text-[#66625A]">{{ $review->comment }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($order->disputes->isNotEmpty())
            <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-6">
                <h2 class="font-serif text-xl font-medium text-[#1C1B18]">Riwayat kendala / sengketa</h2>
                <ul class="mt-3 divide-y divide-[#E4DDD2] text-sm">
                    @foreach ($order->disputes as $dispute)
                        <li class="py-3">
                            <div class="flex items-center justify-between gap-2">
                                <p class="font-medium text-[#1C1B18]">{{ $dispute->reason }}</p>
                                <span class="rounded-[4px] border border-[#9A4A28]/30 bg-[#FDF6EE] px-2.5 py-0.5 text-xs font-medium text-[#9A4A28]">{{ $dispute->status }}</span>
                            </div>
                            @if ($dispute->description)
                                <p class="mt-1 text-[#66625A]">{{ $dispute->description }}</p>
                            @endif
                            @if ((float) $dispute->fine_amount > 0)
                                <p class="mt-1 text-xs font-medium tabular-nums text-[#9A4A28]">Denda: Rp {{ number_format((float) $dispute->fine_amount, 0, ',', '.') }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-customer>
