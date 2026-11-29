<x-layouts::app.sidebar :title="'Laporan & Pencairan — ' . $tenant->name">
    <main class="mx-auto max-w-6xl space-y-6 p-4 sm:p-8">
        <header>
            <p class="text-xs font-bold uppercase tracking-wider text-[#B45309]">{{ $tenant->name }}</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#18231D]">Laporan Penyewaan &amp; Pencairan Dana</h1>
            <p class="mt-1 text-sm text-[#58665E]">Pantau pendapatan pesanan selesai dan ajukan pencairan dana toko.</p>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-[#E7EFE7] p-4 text-sm font-medium text-[#1F4D3A]">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-red-200 bg-[#FCEDEE] p-4 text-sm text-[#A32D35]">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-[#DCE3DB] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#58665E]">Total Pendapatan (Selesai)</p>
                <p class="mt-2 text-2xl font-bold text-[#1F4D3A]">Rp {{ number_format($totalGrossRevenue, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-[#DCE3DB] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#58665E]">Diajukan / Dicairkan</p>
                <p class="mt-2 text-2xl font-bold text-[#B45309]">Rp {{ number_format($totalRequestedOrPaid, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-[#DCE3DB] bg-[#E7EFE7] p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#1F4D3A]">Saldo Dapat Dicairkan</p>
                <p class="mt-2 text-2xl font-bold text-[#1F4D3A]">Rp {{ number_format($availableBalance, 0, ',', '.') }}</p>
            </div>
        </section>

        <section class="rounded-2xl border border-[#DCE3DB] bg-white p-6 shadow-sm">
            <h2 class="text-lg font-bold text-[#18231D]">Ajukan Pencairan Dana</h2>
            <p class="mt-1 text-sm text-[#58665E]">Minimal pencairan Rp 10.000. Pengajuan hanya dapat dilakukan oleh owner toko.</p>

            <form action="{{ route('tenant.finance.payouts.store', $tenant) }}" method="POST" class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
                @csrf
                <div class="flex-1">
                    <label for="amount" class="block text-sm font-semibold text-[#18231D]">Nominal Pencairan (Rp)</label>
                    <input
                        type="number"
                        name="amount"
                        id="amount"
                        min="10000"
                        max="{{ $availableBalance }}"
                        step="1000"
                        value="{{ old('amount') }}"
                        required
                        class="mt-1 block w-full rounded-lg border border-[#C8D3C9] bg-[#F5F1E8] px-3 py-2.5 text-sm text-[#18231D] focus:border-[#1F4D3A] focus:bg-white focus:outline-none"
                    >
                </div>
                <button
                    type="submit"
                    @disabled($availableBalance < 10000)
                    class="rounded-lg bg-[#1F4D3A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#173b2c] disabled:cursor-not-allowed disabled:bg-[#DCE3DB] disabled:text-[#58665E]"
                >
                    Ajukan Pencairan
                </button>
            </form>
        </section>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="overflow-hidden rounded-2xl border border-[#DCE3DB] bg-white shadow-sm">
                <div class="border-b border-[#DCE3DB] px-5 py-4">
                    <h2 class="text-lg font-bold text-[#18231D]">Riwayat Penyewaan</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#DCE3DB] text-sm">
                        <thead class="bg-[#E7EFE7] text-left text-[#1F4D3A]">
                            <tr>
                                <th class="px-4 py-3 font-semibold">No. Pesanan</th>
                                <th class="px-4 py-3 font-semibold">Pelanggan</th>
                                <th class="px-4 py-3 font-semibold">Status</th>
                                <th class="px-4 py-3 text-right font-semibold">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DCE3DB]">
                            @forelse ($orders as $order)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $order->order_number }}</td>
                                    <td class="px-4 py-3">{{ $order->user->name ?? 'Pelanggan' }}</td>
                                    <td class="px-4 py-3 capitalize">{{ $order->status }}</td>
                                    <td class="px-4 py-3 text-right font-semibold text-[#1F4D3A]">Rp {{ number_format((float) ($order->total_amount ?? 0), 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-[#58665E]">Belum ada pesanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">{{ $orders->links() }}</div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-[#DCE3DB] bg-white shadow-sm">
                <div class="border-b border-[#DCE3DB] px-5 py-4">
                    <h2 class="text-lg font-bold text-[#18231D]">Riwayat Pencairan Dana</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#DCE3DB] text-sm">
                        <thead class="bg-[#E7EFE7] text-left text-[#1F4D3A]">
                            <tr>
                                <th class="px-4 py-3 font-semibold">Referensi</th>
                                <th class="px-4 py-3 font-semibold">Nominal</th>
                                <th class="px-4 py-3 font-semibold">Status</th>
                                <th class="px-4 py-3 font-semibold">Dibuat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DCE3DB]">
                            @forelse ($payouts as $payout)
                                <tr>
                                    <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $payout->reference_code ?? '-' }}</td>
                                    <td class="px-4 py-3 font-semibold text-[#1F4D3A]">Rp {{ number_format((float) $payout->amount, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3">
                                        <span class="rounded-full bg-[#FFF1D9] px-2.5 py-0.5 text-xs font-semibold capitalize text-[#B45309]">
                                            {{ $payout->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-[#58665E]">{{ $payout->created_at?->format('d M Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-[#58665E]">Belum ada pengajuan pencairan dana.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-4">{{ $payouts->links() }}</div>
            </section>
        </div>
    </main>
</x-layouts::app.sidebar>
