<x-layouts::app title="Persetujuan Pencairan Dana">
    <main class="mx-auto max-w-6xl space-y-6 p-4 sm:p-8">
        <header>
            <p class="text-xs font-bold uppercase tracking-wider text-[#9A4A28]">Super Admin Platform</p>
            <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight text-[#1C1B18]">Persetujuan Pencairan Dana</h1>
            <p class="mt-1 text-sm text-[#66625A]">Tinjau dan proses pengajuan penarikan dana dari seluruh toko mitra.</p>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-[4px] border border-emerald-200 bg-[#F1ECE3] p-4 text-sm font-medium text-[#2B3E2F]">
                {{ session('success') }}
            </div>
        @endif

        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#66625A]">Antrean Menunggu</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-[#9A4A28]">{{ $pendingCount }} pengajuan</p>
            </div>
            <div class="rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#66625A]">Nominal Menunggu</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-[#1C1B18]">Rp {{ number_format($pendingAmount, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#66625A]">Total Sudah Dicairkan</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-[#2B3E2F]">Rp {{ number_format($completedAmount, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-[4px] border border-[#E4DDD2] bg-[#F1ECE3] p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#2B3E2F]">Komisi Platform ({{ rtrim(rtrim(number_format($commissionRate, 2, '.', ''), '0'), '.') }}%)</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-[#2B3E2F]">Rp {{ number_format($platformCommissionRevenue, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-[#2B3E2F]/80">Estimasi profit dari sewa selesai</p>
            </div>
        </section>

        <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-[#1C1B18]">Pengaturan Komisi Platform</h2>
                    <p class="mt-0.5 text-xs text-[#66625A]">
                        Persentase otomatis dipotong dari pendapatan kotor toko (0% – 25%, default 3%). Perubahan langsung berlaku di perhitungan saldo toko.
                    </p>
                </div>
                <form method="POST" action="{{ route('admin.commission.update') }}" class="flex shrink-0 items-center gap-2">
                    @csrf
                    @method('PUT')
                    <div class="relative">
                        <input
                            type="number"
                            name="commission_rate"
                            min="0"
                            max="25"
                            step="0.5"
                            required
                            value="{{ old('commission_rate', $commissionRate) }}"
                            class="w-24 rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 pr-7 text-sm font-semibold tabular-nums text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                        >
                        <span class="pointer-events-none absolute top-2 right-2.5 text-sm font-semibold text-[#66625A]">%</span>
                    </div>
                    <button type="submit" class="rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-sm font-semibold text-white hover:bg-[#1F2E22]">
                        Simpan Komisi
                    </button>
                </form>
            </div>
        </section>

        <form method="GET" action="{{ route('admin.payouts.index') }}" class="flex flex-wrap gap-3">
            <select name="status" class="rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18]">
                <option value="">Semua status</option>
                <option value="pending" @selected($status === 'pending')>Pending</option>
                <option value="completed" @selected($status === 'completed')>Completed</option>
                <option value="rejected" @selected($status === 'rejected')>Rejected</option>
            </select>
            <button type="submit" class="rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-sm font-semibold text-white hover:bg-[#1F2E22]">
                Filter
            </button>
        </form>

        <section class="overflow-hidden rounded-[4px] border border-[#E4DDD2] bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#E4DDD2] text-sm">
                    <thead class="bg-[#F1ECE3] text-left text-[#2B3E2F]">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Referensi</th>
                            <th class="px-5 py-3 font-semibold">Toko</th>
                            <th class="px-5 py-3 font-semibold">Rekening Tujuan</th>
                            <th class="px-5 py-3 font-semibold">Nominal</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Diajukan</th>
                            <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4DDD2]">
                        @forelse ($payouts as $payout)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs font-semibold">{{ $payout->reference_code }}</td>
                                <td class="px-5 py-3.5 font-semibold text-[#1C1B18]">{{ $payout->tenant->name ?? '-' }}</td>
                                <td class="px-5 py-3.5 text-xs">
                                    @if ($payout->bank_name)
                                        <p class="font-semibold text-[#1C1B18]">{{ $payout->bank_name }} · <span class="font-mono">{{ $payout->account_number }}</span></p>
                                        <p class="text-[#66625A]">a.n. {{ $payout->account_holder }}</p>
                                    @else
                                        <span class="text-[#66625A]">Belum diisi</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 font-semibold tabular-nums text-[#2B3E2F]">Rp {{ number_format((float) $payout->amount, 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5">
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-bold capitalize {{ $payout->status === 'completed' ? 'bg-[#F1ECE3] text-[#2B3E2F]' : ($payout->status === 'rejected' ? 'bg-[#FDF6EE] text-[#9A4A28]' : 'bg-[#FDF6EE] text-[#9A4A28]') }}">
                                        {{ $payout->status }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs tabular-nums text-[#66625A]">{{ $payout->created_at?->format('d M Y H:i') }}</td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-right">
                                    @if ($payout->status === 'pending')
                                        <div class="inline-flex gap-2">
                                            <form method="POST" action="{{ route('admin.payouts.status', $payout) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="rounded-[4px] bg-[#2B3E2F] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#1F2E22]">
                                                    Setujui
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.payouts.status', $payout) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="rounded-[4px] border border-red-200 bg-[#FDF6EE] px-3 py-1.5 text-xs font-semibold text-[#9A4A28] hover:bg-red-100">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-[#66625A]">
                                            {{ $payout->paid_at ? 'Dibayar ' . $payout->paid_at->format('d M Y') : 'Selesai diproses' }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center text-[#66625A]">
                                    Belum ada pengajuan pencairan dana.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{ $payouts->links() }}
    </main>
</x-layouts::app>
