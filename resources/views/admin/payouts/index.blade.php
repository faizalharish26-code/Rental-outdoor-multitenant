<x-layouts::app title="Pencairan &amp; Komisi Platform">
    <main class="mx-auto max-w-6xl space-y-6 p-4 sm:p-8">
        <header>
            <p class="text-xs font-bold uppercase tracking-wider text-[#9A4A28]">Super Admin Platform</p>
            <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight text-[#1C1B18]">Pencairan Dana &amp; Komisi Platform</h1>
            <p class="mt-1 text-sm text-[#66625A]">Pencairan dana toko diproses otomatis setiap hari pukul <strong>14.00 WIB</strong>. Pantau komisi platform dan log pencairan toko di bawah ini.</p>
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
                <p class="text-xs font-semibold uppercase text-[#2B3E2F]">Saldo Komisi Platform ({{ rtrim(rtrim(number_format($commissionRate, 2, '.', ''), '0'), '.') }}%)</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-[#2B3E2F]">Rp {{ number_format($platformCommissionRevenue, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-[#2B3E2F]/80">Total masuk Rp {{ number_format($platformCommissionTotal, 0, ',', '.') }} · Ditarik Rp {{ number_format($platformCommissionWithdrawn, 0, ',', '.') }}</p>
            </div>
        </section>

        <section class="space-y-5 rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-4 border-b border-[#E4DDD2] pb-5 sm:flex-row sm:items-end sm:justify-between">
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

            <div>
                <h3 class="text-sm font-bold text-[#1C1B18]">Cairkan Komisi Platform</h3>
                <p class="mt-0.5 text-xs text-[#66625A]">
                    Tarik saldo komisi platform ke rekening perusahaan/pengelola (minimal Rp 1.000).
                </p>

                <form method="POST" action="{{ route('admin.commission.withdraw') }}" class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                    @csrf
                    <select
                        name="bank_name"
                        required
                        class="rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                    >
                        <option value="">Bank / E-Wallet</option>
                        @foreach ($supportedBanks as $bank)
                            <option value="{{ $bank }}" @selected(old('bank_name') === $bank)>{{ $bank }}</option>
                        @endforeach
                    </select>
                    <input
                        type="text"
                        name="account_number"
                        value="{{ old('account_number') }}"
                        placeholder="No. Rekening / E-Wallet"
                        required
                        class="rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                    >
                    <input
                        type="text"
                        name="account_holder"
                        value="{{ old('account_holder') }}"
                        placeholder="Atas Nama"
                        required
                        class="rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                    >
                    <input
                        type="number"
                        name="amount"
                        min="1000"
                        max="{{ $platformCommissionRevenue }}"
                        step="500"
                        value="{{ old('amount') }}"
                        placeholder="Nominal (Rp)"
                        required
                        class="rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm tabular-nums text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                    >
                    <button
                        type="submit"
                        @disabled($platformCommissionRevenue < 1000)
                        class="rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-sm font-semibold text-white hover:bg-[#1F2E22] disabled:cursor-not-allowed disabled:bg-[#E4DDD2] disabled:text-[#66625A]"
                    >
                        Cairkan Komisi
                    </button>
                </form>

                @if (! empty($commissionWithdrawals))
                    <div class="mt-4 overflow-x-auto rounded-[4px] border border-[#E4DDD2]">
                        <table class="min-w-full divide-y divide-[#E4DDD2] text-xs">
                            <thead class="bg-[#FAF8F4] text-left text-[#66625A]">
                                <tr>
                                    <th class="px-4 py-2 font-semibold">Referensi</th>
                                    <th class="px-4 py-2 font-semibold">Tujuan Rekening</th>
                                    <th class="px-4 py-2 font-semibold">Nominal</th>
                                    <th class="px-4 py-2 font-semibold">Tanggal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E4DDD2]">
                                @foreach (array_slice($commissionWithdrawals, 0, 5) as $wd)
                                    <tr>
                                        <td class="whitespace-nowrap px-4 py-2 font-mono font-semibold text-[#1C1B18]">{{ $wd['reference_code'] }}</td>
                                        <td class="px-4 py-2 text-[#1C1B18]">{{ $wd['bank_name'] }} · <span class="font-mono">{{ $wd['account_number'] }}</span> (a.n. {{ $wd['account_holder'] }})</td>
                                        <td class="whitespace-nowrap px-4 py-2 font-semibold tabular-nums text-[#2B3E2F]">Rp {{ number_format((float) $wd['amount'], 0, ',', '.') }}</td>
                                        <td class="whitespace-nowrap px-4 py-2 tabular-nums text-[#66625A]">{{ \Illuminate\Support\Carbon::parse($wd['withdrawn_at'])->format('d M Y H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </section>

        <section class="overflow-hidden rounded-[4px] border border-[#E4DDD2] bg-white shadow-sm">
            <div class="border-b border-[#E4DDD2] px-5 py-4">
                <h2 class="text-base font-bold text-[#1C1B18]">Rincian Komisi per Toko Mitra ({{ rtrim(rtrim(number_format($commissionRate, 2, '.', ''), '0'), '.') }}%)</h2>
                <p class="mt-0.5 text-xs text-[#66625A]">Rekap kontribusi komisi platform dari seluruh pesanan selesai tiap toko aktif.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#E4DDD2] text-sm">
                    <thead class="bg-[#F1ECE3] text-left text-[#2B3E2F]">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Toko Mitra</th>
                            <th class="px-5 py-3 text-right font-semibold">Pesanan Selesai</th>
                            <th class="px-5 py-3 text-right font-semibold">Pendapatan Kotor</th>
                            <th class="px-5 py-3 text-right font-semibold">Komisi Platform</th>
                            <th class="px-5 py-3 text-right font-semibold">Hak Bersih Toko</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4DDD2]">
                        @forelse ($tenantCommissions as $row)
                            <tr>
                                <td class="px-5 py-3 font-semibold text-[#1C1B18]">{{ $row['tenant']->name }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right tabular-nums text-[#66625A]">{{ $row['orders_count'] }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right tabular-nums text-[#1C1B18]">Rp {{ number_format($row['gross'], 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right font-semibold tabular-nums text-[#9A4A28]">Rp {{ number_format($row['commission'], 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right font-semibold tabular-nums text-[#2B3E2F]">Rp {{ number_format($row['net'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-[#66625A]">Belum ada toko mitra aktif.</td>
                            </tr>
                        @endforelse
                    </tbody>
                    @if ($tenantCommissions->isNotEmpty())
                        <tfoot class="bg-[#FAF8F4] font-bold">
                            <tr>
                                <td class="px-5 py-3 text-[#1C1B18]">Total Seluruh Toko Aktif</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right tabular-nums text-[#1C1B18]">{{ $tenantCommissions->sum('orders_count') }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right tabular-nums text-[#1C1B18]">Rp {{ number_format($tenantCommissions->sum('gross'), 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right tabular-nums text-[#9A4A28]">Rp {{ number_format($tenantCommissions->sum('commission'), 0, ',', '.') }}</td>
                                <td class="whitespace-nowrap px-5 py-3 text-right tabular-nums text-[#2B3E2F]">Rp {{ number_format($tenantCommissions->sum('net'), 0, ',', '.') }}</td>
                            </tr>
                        </tfoot>
                    @endif
                </table>
            </div>
        </section>

        <section class="overflow-hidden rounded-[4px] border border-[#E4DDD2] bg-white shadow-sm">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#E4DDD2] px-5 py-4">
                <div>
                    <h2 class="text-base font-bold text-[#1C1B18]">Log Pencairan Otomatis Toko</h2>
                    <p class="mt-0.5 text-xs text-[#66625A]">
                        Seluruh pengajuan pencairan dari toko mitra dijadwalkan cair otomatis setiap hari pukul <strong>14.00 WIB</strong> ke rekening terdaftar.
                    </p>
                </div>
                <span class="inline-flex items-center whitespace-nowrap rounded-full bg-[#F1ECE3] px-3 py-1 text-xs font-semibold text-[#2B3E2F]">
                    Auto-payout · 14.00 WIB
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#E4DDD2] text-sm">
                    <thead class="bg-[#F1ECE3] text-left text-[#2B3E2F]">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Referensi</th>
                            <th class="px-5 py-3 font-semibold">Toko</th>
                            <th class="px-5 py-3 font-semibold">Rekening Tujuan</th>
                            <th class="px-5 py-3 font-semibold">Nominal</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Waktu / Keterangan</th>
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
                                    <span class="inline-flex items-center whitespace-nowrap rounded-full px-2.5 py-0.5 text-xs font-bold capitalize {{ $payout->status === 'completed' ? 'bg-[#F1ECE3] text-[#2B3E2F]' : 'bg-[#FDF6EE] text-[#9A4A28]' }}">
                                        {{ $payout->status === 'pending' ? 'Terjadwal 14.00 WIB' : $payout->status }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs tabular-nums text-[#66625A]">
                                    @if ($payout->paid_at)
                                        Cair otomatis {{ $payout->paid_at->format('d M Y H:i') }}
                                    @else
                                        Diajukan {{ $payout->created_at?->format('d M Y H:i') }}
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-[#66625A]">
                                    Belum ada log pencairan dana toko.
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
