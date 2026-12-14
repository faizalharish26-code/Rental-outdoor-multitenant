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

        <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-[4px] border border-[#E4DDD2] bg-[#F1ECE3] p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#2B3E2F]">Saldo Tersedia (Bersih)</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-[#2B3E2F]">Rp {{ number_format($availableBalance, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-[#2B3E2F]/80">Siap dicairkan setelah komisi {{ rtrim(rtrim(number_format($commissionRate, 2, '.', ''), '0'), '.') }}%</p>
            </div>
            <div class="rounded-[4px] border border-[#E4DDD2] bg-[#FDF6EE] p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#9A4A28]">Saldo Dalam Kliring</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-[#9A4A28]">Rp {{ number_format($clearingBalance, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-[#9A4A28]/80">Masuk ke saldo tersedia setelah {{ $clearingDays }} hari</p>
            </div>
            <div class="rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#66625A]">Diajukan / Dicairkan</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-[#1C1B18]">Rp {{ number_format($totalRequestedOrPaid, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-[#66625A]">Total payout diproses &amp; selesai</p>
            </div>
            <div class="rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#66625A]">Pendapatan Online (Selesai)</p>
                <p class="mt-2 text-2xl font-bold tabular-nums text-[#2B3E2F]">Rp {{ number_format($totalGrossRevenue, 0, ',', '.') }}</p>
                <p class="mt-1 text-xs text-[#66625A]">Komisi {{ rtrim(rtrim(number_format($commissionRate, 2, '.', ''), '0'), '.') }}%: Rp {{ number_format($platformCommissionAmount, 0, ',', '.') }} · Walk-in: Rp {{ number_format($walkInRevenue ?? 0, 0, ',', '.') }}</p>
            </div>
        </section>

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-[#1C1B18]">Rekening Pencairan Utama</h2>
                <p class="mt-1 text-sm text-[#66625A]">Simpan rekening bank atau e-wallet toko agar otomatis terisi saat mengajukan pencairan.</p>

                <form action="{{ route('tenant.finance.bank-account.update', $tenant) }}" method="POST" class="mt-4 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="payout_bank_name" class="block text-sm font-semibold text-[#1C1B18]">Bank / E-Wallet</label>
                        <select
                            name="payout_bank_name"
                            id="payout_bank_name"
                            required
                            class="mt-1 block min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                        >
                            <option value="">Pilih bank atau e-wallet</option>
                            @foreach ($supportedBanks as $bank)
                                <option value="{{ $bank }}" @selected(old('payout_bank_name', $tenant->payout_bank_name) === $bank)>
                                    {{ $bank }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="payout_account_number" class="block text-sm font-semibold text-[#1C1B18]">Nomor Rekening / HP E-Wallet</label>
                        <input
                            type="text"
                            name="payout_account_number"
                            id="payout_account_number"
                            value="{{ old('payout_account_number', $tenant->payout_account_number) }}"
                            placeholder="Contoh: 1234567890"
                            required
                            class="mt-1 block min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="payout_account_holder" class="block text-sm font-semibold text-[#1C1B18]">Nama Pemilik Rekening</label>
                        <input
                            type="text"
                            name="payout_account_holder"
                            id="payout_account_holder"
                            value="{{ old('payout_account_holder', $tenant->payout_account_holder) }}"
                            placeholder="Sesuai buku tabungan / akun e-wallet"
                            required
                            class="mt-1 block min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                        >
                    </div>

                    <button
                        type="submit"
                        class="rounded-[4px] border border-[#2B3E2F] bg-white px-4 py-2.5 text-sm font-semibold text-[#2B3E2F] hover:bg-[#F1ECE3]"
                    >
                        Simpan Rekening Utama
                    </button>
                </form>
            </section>

            <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-6 shadow-sm">
                <h2 class="text-lg font-bold text-[#1C1B18]">Ajukan Pencairan Dana</h2>
                <p class="mt-1 text-sm text-[#66625A]">Minimal pencairan Rp 10.000 dari <strong>Saldo Tersedia</strong>. Pencairan diproses <strong>otomatis setiap hari pukul 14.00 WIB</strong> (kliring {{ $clearingDays }} hari).</p>

                <form action="{{ route('tenant.finance.payouts.store', $tenant) }}" method="POST" class="mt-4 space-y-4">
                    @csrf

                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="bank_name" class="block text-sm font-semibold text-[#1C1B18]">Bank / E-Wallet Tujuan</label>
                            <select
                                name="bank_name"
                                id="bank_name"
                                required
                                class="mt-1 block min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                            >
                                <option value="">Pilih tujuan</option>
                                @foreach ($supportedBanks as $bank)
                                    <option value="{{ $bank }}" @selected(old('bank_name', $tenant->payout_bank_name) === $bank)>
                                        {{ $bank }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="account_number" class="block text-sm font-semibold text-[#1C1B18]">No. Rekening / E-Wallet</label>
                            <input
                                type="text"
                                name="account_number"
                                id="account_number"
                                value="{{ old('account_number', $tenant->payout_account_number) }}"
                                placeholder="Contoh: 1234567890"
                                required
                                class="mt-1 block min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="account_holder" class="block text-sm font-semibold text-[#1C1B18]">Atas Nama</label>
                        <input
                            type="text"
                            name="account_holder"
                            id="account_holder"
                            value="{{ old('account_holder', $tenant->payout_account_holder) }}"
                            placeholder="Nama pemilik rekening tujuan"
                            required
                            class="mt-1 block min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                        >
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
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
                                class="mt-1 block min-h-11 w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm tabular-nums text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none"
                            >
                        </div>
                        <button
                            type="submit"
                            @disabled($availableBalance < 10000)
                            class="min-h-11 rounded-[4px] bg-[#2B3E2F] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#1F2E22] disabled:cursor-not-allowed disabled:bg-[#E4DDD2] disabled:text-[#66625A]"
                        >
                            Ajukan Pencairan
                        </button>
                    </div>
                </form>
            </section>
        </div>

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
                                <th class="px-4 py-3 font-semibold">Status Dana</th>
                                <th class="px-4 py-3 text-right font-semibold">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4DDD2]">
                            @php
                                $clearingCutoff = now()->subDays($clearingDays);
                            @endphp
                            @forelse ($orders as $order)
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-semibold">{{ $order->order_number }}</td>
                                    <td class="px-4 py-3">
                                        <span>{{ $order->customerDisplayName() }}</span>
                                        @if ($order->isWalkIn())
                                            <span class="ml-1 inline-flex items-center whitespace-nowrap rounded-full bg-[#FDF6EE] px-2 py-0.5 text-[10px] font-semibold text-[#9A4A28]">Walk-in</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 capitalize">{{ $order->status }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        @if ($order->isWalkIn())
                                            <span class="inline-flex items-center whitespace-nowrap rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-semibold text-[#66625A]">
                                                Bayar di toko (Walk-in)
                                            </span>
                                        @elseif ($order->status === 'completed' && $order->updated_at && $order->updated_at->lte($clearingCutoff))
                                            <span class="inline-flex items-center whitespace-nowrap rounded-full bg-[#F1ECE3] px-2.5 py-0.5 text-xs font-semibold text-[#2B3E2F]">
                                                Sudah cair
                                            </span>
                                        @elseif ($order->status === 'completed' && $order->updated_at)
                                            <span class="inline-flex items-center whitespace-nowrap rounded-full bg-[#FDF6EE] px-2.5 py-0.5 text-xs font-semibold text-[#9A4A28]">
                                                Kliring · cair {{ $order->updated_at->copy()->addDays($clearingDays)->format('d M') }}
                                            </span>
                                        @elseif (in_array($order->status, ['paid', 'fulfilled', 'picked_up'], true))
                                            <span class="inline-flex items-center whitespace-nowrap rounded-full bg-[#FDF6EE] px-2.5 py-0.5 text-xs font-semibold text-[#9A4A28]">
                                                Kliring (sewa berjalan)
                                            </span>
                                        @else
                                            <span class="text-xs text-[#66625A]">-</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-right font-semibold tabular-nums text-[#2B3E2F]">Rp {{ number_format((float) ($order->total_amount ?? 0), 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-[#66625A]">Belum ada pesanan.</td>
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
                                <th class="px-4 py-3 font-semibold">Rekening Tujuan</th>
                                <th class="px-4 py-3 font-semibold">Nominal</th>
                                <th class="px-4 py-3 font-semibold">Status</th>
                                <th class="px-4 py-3 font-semibold">Dibuat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4DDD2]">
                            @forelse ($payouts as $payout)
                                <tr>
                                    <td class="whitespace-nowrap px-4 py-3 font-mono text-xs font-semibold">{{ $payout->reference_code ?? '-' }}</td>
                                    <td class="px-4 py-3 text-xs">
                                        @if ($payout->bank_name)
                                            <p class="font-semibold text-[#1C1B18]">{{ $payout->bank_name }} · <span class="font-mono">{{ $payout->account_number }}</span></p>
                                            <p class="text-[#66625A]">a.n. {{ $payout->account_holder }}</p>
                                        @else
                                            <span class="text-[#66625A]">-</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 font-semibold tabular-nums text-[#2B3E2F]">Rp {{ number_format((float) $payout->amount, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <span class="inline-flex items-center whitespace-nowrap rounded-full bg-[#FDF6EE] px-2.5 py-0.5 text-xs font-semibold capitalize text-[#9A4A28]">
                                            {{ $payout->status }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3 text-xs tabular-nums text-[#66625A]">{{ $payout->created_at?->format('d M Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-8 text-center text-[#66625A]">Belum ada pengajuan pencairan dana.</td>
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
