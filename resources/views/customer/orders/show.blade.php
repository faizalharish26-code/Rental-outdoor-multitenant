<x-layouts::app :title="'Detail Pesanan — ' . $order->order_number">
    <main class="mx-auto max-w-5xl space-y-6 p-4 sm:p-8">
        <a
            href="{{ route('customer.orders.index') }}"
            class="inline-flex items-center text-sm font-semibold text-[#1F4D3A] hover:underline"
        >
            &larr; Kembali ke Pesanan Saya
        </a>

        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-[#E7EFE7] p-4 text-sm font-medium text-[#1F4D3A]">
                {{ session('success') }}
            </div>
        @endif

        <header class="flex flex-wrap items-start justify-between gap-4 rounded-2xl border border-[#DCE3DB] bg-white p-6 shadow-sm">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#B45309]">
                    {{ $order->tenant->name ?? '-' }}
                </p>
                <h1 class="mt-1 text-2xl font-bold text-[#18231D]">
                    Detail Pesanan {{ $order->order_number }}
                </h1>
                <p class="mt-1 text-sm text-[#58665E]">
                    Periode: {{ \Illuminate\Support\Carbon::parse($order->start_date)->format('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($order->end_date)->format('d M Y') }}
                </p>
            </div>
            <span class="inline-flex rounded-full bg-[#E7EFE7] px-3 py-1 text-xs font-bold uppercase text-[#1F4D3A]">
                {{ $order->status }}
            </span>
        </header>

        <section class="overflow-hidden rounded-2xl border border-[#DCE3DB] bg-white shadow-sm">
            <div class="border-b border-[#DCE3DB] px-6 py-4">
                <h2 class="text-lg font-bold text-[#18231D]">Rincian Item</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#DCE3DB] text-sm">
                    <thead class="bg-[#E7EFE7] text-left text-[#1F4D3A]">
                        <tr>
                            <th class="px-6 py-3 font-semibold">Produk</th>
                            <th class="px-6 py-3 font-semibold">Qty</th>
                            <th class="px-6 py-3 font-semibold">Tarif / Hari</th>
                            <th class="px-6 py-3 text-right font-semibold">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#DCE3DB]">
                        @foreach ($order->items as $item)
                            <tr>
                                <td class="px-6 py-3.5 font-medium text-[#18231D]">{{ $item->product->name ?? 'Produk' }}</td>
                                <td class="px-6 py-3.5">{{ $item->quantity }}</td>
                                <td class="px-6 py-3.5">Rp {{ number_format((float) ($item->price_per_day ?? 0), 0, ',', '.') }}</td>
                                <td class="px-6 py-3.5 text-right font-semibold text-[#1F4D3A]">Rp {{ number_format((float) ($item->subtotal ?? 0), 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#DCE3DB] bg-[#F5F1E8]/60 px-6 py-4 text-sm">
                <span>DP: <strong>Rp {{ number_format((float) $order->deposit_amount, 0, ',', '.') }}</strong> ({{ $order->payment_status }})</span>
                <span class="text-lg font-bold text-[#1F4D3A]">Total: Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</span>
            </div>
        </section>

        <section class="flex flex-wrap gap-3">
            @if ($order->payment)
                <a
                    href="{{ route('payments.show', $order) }}"
                    class="rounded-lg bg-[#1F4D3A] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#173b2c]"
                >
                    Lihat Pembayaran DP
                </a>
            @endif

            @if ($order->status === 'completed')
                <a
                    href="{{ route('customer.reviews.create', $order) }}"
                    class="rounded-lg bg-[#E7EFE7] px-4 py-2.5 text-sm font-semibold text-[#1F4D3A] hover:bg-[#d7e5d7]"
                >
                    Beri Ulasan
                </a>
            @endif

            <a
                href="{{ route('customer.disputes.create', $order) }}"
                class="rounded-lg border border-amber-300 bg-[#FFF1D9] px-4 py-2.5 text-sm font-semibold text-[#B45309] hover:bg-amber-100"
            >
                Laporkan Kendala / Sengketa
            </a>
        </section>

        @if ($order->reviews->isNotEmpty())
            <section class="rounded-2xl border border-[#DCE3DB] bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-[#18231D]">Ulasan Anda</h2>
                <ul class="mt-3 divide-y divide-[#DCE3DB] text-sm">
                    @foreach ($order->reviews as $review)
                        <li class="py-3">
                            <p class="font-semibold text-[#1F4D3A]">Rating: {{ $review->rating }}/5</p>
                            @if ($review->comment)
                                <p class="mt-1 text-[#58665E]">{{ $review->comment }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($order->disputes->isNotEmpty())
            <section class="rounded-2xl border border-[#DCE3DB] bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-[#18231D]">Riwayat Kendala / Sengketa</h2>
                <ul class="mt-3 divide-y divide-[#DCE3DB] text-sm">
                    @foreach ($order->disputes as $dispute)
                        <li class="py-3">
                            <div class="flex items-center justify-between gap-2">
                                <p class="font-semibold text-[#18231D]">{{ $dispute->reason }}</p>
                                <span class="rounded-full bg-[#FFF1D9] px-2.5 py-0.5 text-xs font-semibold text-[#B45309]">{{ $dispute->status }}</span>
                            </div>
                            @if ($dispute->description)
                                <p class="mt-1 text-[#58665E]">{{ $dispute->description }}</p>
                            @endif
                            @if ((float) $dispute->fine_amount > 0)
                                <p class="mt-1 text-xs font-semibold text-[#A32D35]">Denda: Rp {{ number_format((float) $dispute->fine_amount, 0, ',', '.') }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </main>
</x-layouts::app>
