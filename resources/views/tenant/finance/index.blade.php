<x-layouts::app :title="'Laporan & Pencairan — ' . $tenant->name">
    <main class="mx-auto max-w-6xl space-y-6 p-4 sm:p-8">
        <header>
            <p class="text-xs font-bold uppercase tracking-wider text-[#9A4A28]">{{ $tenant->name }}</p>
            <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight text-[#1C1B18]">Laporan Penyewaan &amp; Pencairan Dana</h1>
            <p class="mt-1 text-sm text-[#66625A]">Pantau pendapatan pesanan selesai dan ajukan pencairan dana toko.</p>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-[4px] border border-emerald-200 bg-[#F1ECE3] p-4 text-sm font-medium text-[#2B3E2F]">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-[4px] border border-red-200 bg-[#FDF6EE] p-4 text-sm text-[#9A4A28]">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#66625A]">Total Pendapatan (Selesai)</p>
                <p class="mt-2 text-2xl font-bold text-[#2B3E2F]">Rp {{ number_format($totalGrossRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#66625A]">Diajukan / Dicairkan</p>
                <p class="mt-2 text-2xl font-bold text-[#9A4A28]">Rp {{ number_format($totalRequestedOrPaid, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-[4px] border border-[#E4DDD2] bg-[#F1ECE3] p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#2B3E2F]">Saldo Dapat Dicairkan</p>
                <p class="mt-2 text-2xl font-bold text-[#2B3E2F]">Rp {{ number_format($availableBalance, 0, ',', '.') }}</p>
            </div>
        </section>

        <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#1C1B18]">Ajukan Pencairan Dana</h2>
            <p class="mt-1 text-sm text-[#66625A]">Minimal pencairan Rp 10.000. Pengajuan hanya dapat dilakukan oleh owner toko.</p>

            <form action="{{ route('tenant.finance.payouts.store', $tenant) }}" method="POST" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
                @csrf
                <div class="flex-1">
                    <label for="amount" class="block text-sm font-semibold text-[#1C1B18]">Nominal Pencairan (Rp)</label>
                    <input
                        type="number"
                        name="amount"
                        id="amount"
                        min="10000"
                        max="{{ $availableBalance }}"
                        step="1000"
                        value="{{ old('amount') }}"
                        required
                        class="mt-1 block w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3 py-2.5 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:bg-white focus:outline-none"
                    >
                </div>
                <button
                    type="submit"
                    @disabled($availableBalance < 10000)
                    class="rounded-[4px] bg-[#2B3E2F] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1F2E22] disabled:cursor-not-allowed disabled:bg-[#E4DDD2] disabled:text-[#66625A]"
                >
                    Ajukan Pencairan
                </button>
            </form>
        </section>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="overflow-hidden rounded-[4px] border border-[#E4DDD2] bg-white shadow-sm">
                <div class="border-b border-[#E4DDD2] px-5 py-4">
                    <h2 class="text-lg font-bold text-[#1C1B18]">Riwayat Penyewaan</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E4DDD2] text-sm">
                        <thead class="bg-[#F1ECE3] text-left text-[#2B3E2F]">
                            <tr>
                                <th class="px-4 py-3 font-semibold">No. Pesanan</th>
                                <th class="px-4 py-3 font-semibold">Pelanggan</th>
                                <th class="px-4 py-3 font-semibold">Status</th>
                                <th class="px-4 py-3 text-right font-semibold">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4DDD2]">
                            @forelse ($orders as $order)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $order->order_number }}</td>
                                    <td class="px-4 py-3">{{ $order->user->name ?? 'Pelanggan' }}</td>
                                    <td class="px-4 py-3 capitalize">{{ $order->status }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-[#2B3E2F]">Rp {{ number_format((float) ($order->total_amount ?? 0), 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-[#66625A]">Belum ada pesanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">{{ $orders->links() }}</div>
            </section>

            <section class="overflow-hidden rounded-[4px] border border-[#E4DDD2] bg-white shadow-sm">
                <div class="border-b border-[#E4DDD2] px-5 py-4">
                    <h2 class="text-lg font-bold text-[#1C1B18]">Riwayat Pencairan Dana</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E4DDD2] text-sm">
                        <thead class="bg-[#F1ECE3] text-left text-[#2B3E2F]">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Referensi</th>
                                <th class="px-4 py-3 font-semibold">Nominal</th>
                                <th class="px-4 py-3 font-semibold">Status</th>
                                <th class="px-4 py-3 font-semibold">Dibuat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4DDD2]">
                            @forelse ($payouts as $payout)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $payout->reference_code ?? '-' }}</td>
                                    <td class="px-4 py-3 font-semibold text-[#2B3E2F]">Rp {{ number_format((float) $payout->amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full bg-[#FDF6EE] px-2.5 py-0.5 text-xs font-semibold capitalize text-[#9A4A28]">
                                            {{ $payout->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-[#66625A]">{{ $payout->created_at?->format('d M Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-[#66625A]">Belum ada pengajuan pencairan dana.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">{{ $payouts->links() }}</div>
            </section>
        </div>
    </main>
</x-layouts::app>
