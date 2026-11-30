<x-customer title="Pesanan Saya — RentalOutdoor">
    <div class="mx-auto max-w-6xl space-y-6 p-4 sm:p-8">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-wide text-amber-800 dark:text-amber-300">
                    Area pelanggan
                </p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight">Pesanan Saya</h1>
                <p class="mt-2 text-zinc-600 dark:text-zinc-300">
                    Pantau pembayaran dan status penyewaan perlengkapanmu.
                </p>
            </div>

            <a
                href="{{ route('checkout') }}"
                class="inline-flex min-h-11 items-center rounded-lg bg-[#1F4D3A] px-4 py-2 font-semibold text-white hover:bg-[#173b2c] focus:outline-none focus:ring-4 focus:ring-green-200"
            >
                Buat pesanan
            </a>
        </header>

        @if ($orders->isEmpty())
            <section class="rounded-2xl border border-dashed border-zinc-300 bg-white p-8 text-center dark:border-zinc-700 dark:bg-zinc-900 sm:p-12">
                <div class="mx-auto flex size-14 items-center justify-center rounded-full bg-amber-100 text-amber-900 dark:bg-amber-950 dark:text-amber-200" aria-hidden="true">
                    <flux:icon name="clipboard-document-list" class="size-7" />
                </div>
                <h2 class="mt-4 text-xl font-bold">Belum ada pesanan</h2>
                <p class="mx-auto mt-2 max-w-lg text-zinc-600 dark:text-zinc-300">
                    Pesanan yang kamu buat akan muncul di sini bersama status pembayaran dan periode sewa.
                </p>
                <a
                    href="{{ route('checkout') }}"
                    class="mt-5 inline-flex min-h-11 items-center rounded-lg border-2 border-green-800 px-4 py-2 font-semibold text-green-900 hover:bg-green-50 dark:text-green-200 dark:hover:bg-green-950"
                >
                    Mulai menyewa
                </a>
            </section>
        @else
            <section class="space-y-4" aria-label="Daftar pesanan pelanggan">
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

                    <article class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900 sm:p-6">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-semibold text-amber-800 dark:text-amber-300">
                                    {{ $order->tenant->name }}
                                </p>
                                <h2 class="mt-1 text-lg font-bold">{{ $order->order_number }}</h2>
                                <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-300">
                                    Periode sewa:
                                    {{ \Illuminate\Support\Carbon::parse($order->start_date)->format('d/m/Y') }}
                                    –
                                    {{ \Illuminate\Support\Carbon::parse($order->end_date)->format('d/m/Y') }}
                                </p>
                            </div>

                            <span class="inline-flex min-h-8 items-center rounded-full bg-zinc-100 px-3 py-1 text-sm font-semibold text-zinc-800 dark:bg-zinc-800 dark:text-zinc-100">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        <dl class="mt-5 grid gap-4 border-t border-zinc-200 pt-4 dark:border-zinc-700 sm:grid-cols-3">
                            <div>
                                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Total sewa</dt>
                                <dd class="mt-1 font-semibold">Rp {{ number_format((float) $order->total_amount, 0, ',', '.') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-zinc-500 dark:text-zinc-400">DP</dt>
                                <dd class="mt-1 font-semibold">Rp {{ number_format((float) $order->deposit_amount, 0, ',', '.') }}</dd>
                            </div>
                            <div>
                                <dt class="text-sm text-zinc-500 dark:text-zinc-400">Pembayaran</dt>
                                <dd class="mt-1 font-semibold">
                                    {{ $order->payment_status === 'paid' ? 'Sudah dibayar' : ($order->payment_status === 'cancelled' ? 'Dibatalkan' : 'Belum dibayar') }}
                                </dd>
                            </div>
                        </dl>

                        <div class="mt-5 flex flex-wrap gap-3 border-t border-zinc-200 pt-4 dark:border-zinc-700">
                            <a
                                href="{{ route('customer.orders.show', $order) }}"
                                class="inline-flex min-h-11 items-center rounded-lg bg-[#1F4D3A] px-4 py-2 text-sm font-semibold text-white hover:bg-[#173b2c]"
                            >
                                Detail pesanan
                            </a>
                            @if ($order->payment)
                                <a
                                    href="{{ route('payments.show', $order) }}"
                                    class="inline-flex min-h-11 items-center rounded-lg border-2 border-[#1F4D3A] px-4 py-2 text-sm font-semibold text-[#1F4D3A] hover:bg-[#E7EFE7]"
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
