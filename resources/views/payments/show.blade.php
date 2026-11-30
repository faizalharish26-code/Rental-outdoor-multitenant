<x-customer title="Pembayaran DP — RentalOutdoor">
    <div class="mx-auto max-w-4xl space-y-6 px-5 py-12 sm:px-8">
        <a href="{{ route('customer.orders.show', $order) }}" class="inline-flex items-center text-xs font-medium text-[#66625A] hover:text-[#1C1B18]">
            &larr; Kembali ke detail pesanan
        </a>

        <header class="border-b border-[#E4DDD2] pb-5">
            <p class="text-xs font-medium text-[#9A4A28]">{{ $order->tenant->name }}</p>
            <h1 class="mt-1 font-serif text-3xl font-normal tracking-[-0.02em] text-[#1C1B18] sm:text-4xl">Pembayaran uang muka</h1>
            <p class="mt-1 text-sm text-[#66625A]">Pesanan {{ $order->order_number }}</p>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-[4px] border border-[#2B3E2F]/25 bg-white p-4 text-sm text-[#1C1B18]">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-[4px] border border-[#9A4A28]/40 bg-[#FDF6EE] p-4 text-sm text-[#9A4A28]">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-6">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-[4px] bg-[#FAF8F4] p-4">
                    <p class="text-xs text-[#66625A]">Total sewa</p>
                    <p class="mt-1 text-2xl font-semibold tabular-nums text-[#1C1B18]">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-[4px] border border-[#2B3E2F] bg-[#FAF8F4] p-4">
                    <p class="text-xs font-medium text-[#2B3E2F]">DP 50% yang harus dibayar</p>
                    <p class="mt-1 text-2xl font-semibold tabular-nums text-[#1C1B18]">Rp {{ number_format((float) $order->deposit_amount, 0, ',', '.') }}</p>
                </div>
            </div>

            <dl class="mt-6 grid gap-3 border-t border-[#E4DDD2] pt-5 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs text-[#66625A]">Status pembayaran</dt>
                    <dd class="mt-1 font-medium text-[#1C1B18]">{{ match ($order->payment_status) { 'paid' => 'DP sudah dibayar', 'cancelled' => 'Pesanan dibatalkan', default => 'Menunggu pembayaran' } }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-[#66625A]">Referensi</dt>
                    <dd class="mt-1 font-medium tabular-nums text-[#1C1B18]">{{ $order->payment->reference }}</dd>
                </div>
            </dl>

            <div class="mt-6 border-t border-[#E4DDD2] pt-5">
                @if ($order->payment_status === 'paid')
                    <p class="font-medium text-[#2B3E2F]">Pembayaran tercatat pada {{ $order->payment->paid_at?->format('d/m/Y H:i') }}.</p>
                    <p class="mt-1 text-sm text-[#66625A]">Toko akan meninjau pesananmu sebelum perlengkapan disiapkan.</p>
                @elseif ($order->payment_status === 'cancelled')
                    <p class="font-medium text-[#9A4A28]">Pesanan ini sudah dibatalkan, jadi pembayaran simulasi ditutup.</p>
                @elseif (app()->environment(['local', 'testing']) && $order->payment->provider === 'simulation')
                    <p class="text-sm text-[#66625A]">Mode simulasi untuk pengembangan lokal. Tombol ini tidak melakukan transaksi uang sungguhan.</p>
                    <form method="POST" action="{{ route('payments.simulate', $order) }}" class="mt-4">
                        @csrf
                        <button type="submit" class="inline-flex min-h-11 cursor-pointer items-center rounded-[4px] bg-[#2B3E2F] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#1F2E22]">
                            Simulasikan pembayaran DP
                        </button>
                    </form>
                @else
                    <p class="text-sm text-[#9A4A28]">Instruksi pembayaran gateway belum tersedia.</p>
                @endif
            </div>
        </section>

        <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-6">
            <h2 class="font-serif text-xl font-medium text-[#1C1B18]">Rincian perlengkapan</h2>
            <ul class="mt-4 divide-y divide-[#E4DDD2] text-sm">
                @foreach ($order->items as $item)
                    <li class="flex justify-between gap-4 py-3">
                        <span class="text-[#1C1B18]">{{ $item->product->name }} <span class="text-[#66625A]">&times; {{ $item->quantity }}</span></span>
                        <span class="font-medium tabular-nums text-[#1C1B18]">Rp {{ number_format((float) $item->subtotal, 0, ',', '.') }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
</x-customer>
