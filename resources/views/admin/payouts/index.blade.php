<x-layouts::app title="Persetujuan Pencairan Dana">
    <main class="mx-auto max-w-6xl space-y-6 p-4 sm:p-8">
        <header>
            <p class="text-xs font-bold uppercase tracking-wider text-[#B45309]">Super Admin Platform</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#18231D]">Persetujuan Pencairan Dana</h1>
            <p class="mt-1 text-sm text-[#58665E]">Tinjau dan proses pengajuan penarikan dana dari seluruh toko mitra.</p>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-[#E7EFE7] p-4 text-sm font-medium text-[#1F4D3A]">
                {{ session('success') }}
            </div>
        @endif

        <section class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-[#DCE3DB] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#58665E]">Antrean Menunggu</p>
                <p class="mt-2 text-2xl font-bold text-[#B45309]">{{ $pendingCount }} pengajuan</p>
            </div>
            <div class="rounded-2xl border border-[#DCE3DB] bg-white p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#58665E]">Nominal Menunggu</p>
                <p class="mt-2 text-2xl font-bold text-[#18231D]">Rp {{ number_format($pendingAmount, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-2xl border border-[#DCE3DB] bg-[#E7EFE7] p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase text-[#1F4D3A]">Total Sudah Dicairkan</p>
                <p class="mt-2 text-2xl font-bold text-[#1F4D3A]">Rp {{ number_format($completedAmount, 0, ',', '.') }}</p>
            </div>
        </section>

        <form method="GET" action="{{ route('admin.payouts.index') }}" class="flex flex-wrap gap-3">
            <select name="status" class="rounded-lg border border-[#C8D3C9] bg-white px-3 py-2 text-sm text-[#18231D]">
                <option value="">Semua status</option>
                <option value="pending" @selected($status === 'pending')>Pending</option>
                <option value="completed" @selected($status === 'completed')>Completed</option>
                <option value="rejected" @selected($status === 'rejected')>Rejected</option>
            </select>
            <button type="submit" class="rounded-lg bg-[#1F4D3A] px-4 py-2 text-sm font-semibold text-white hover:bg-[#173b2c]">
                Filter
            </button>
        </form>

        <section class="overflow-hidden rounded-2xl border border-[#DCE3DB] bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#DCE3DB] text-sm">
                    <thead class="bg-[#E7EFE7] text-left text-[#1F4D3A]">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Referensi</th>
                            <th class="px-5 py-3 font-semibold">Toko</th>
                            <th class="px-5 py-3 font-semibold">Nominal</th>
                            <th class="px-5 py-3 font-semibold">Status</th>
                            <th class="px-5 py-3 font-semibold">Diajukan</th>
                            <th class="px-5 py-3 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#DCE3DB]">
                        @forelse ($payouts as $payout)
                            <tr>
                                <td class="px-5 py-3.5 font-mono text-xs font-semibold">{{ $payout->reference_code }}</td>
                                <td class="px-5 py-3.5 font-semibold text-[#18231D]">{{ $payout->tenant->name ?? '-' }}</td>
                                <td class="px-5 py-3.5 font-semibold text-[#1F4D3A]">Rp {{ number_format((float) $payout->amount, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="rounded-full px-2.5 py-0.5 text-xs font-bold capitalize {{ $payout->status === 'completed' ? 'bg-[#E7EFE7] text-[#1F4D3A]' : ($payout->status === 'rejected' ? 'bg-[#FCEDEE] text-[#A32D35]' : 'bg-[#FFF1D9] text-[#B45309]') }}">
                                        {{ $payout->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-[#58665E]">{{ $payout->created_at?->format('d M Y H:i') }}</td>
                                <td class="px-5 py-3.5 text-right">
                                    @if ($payout->status === 'pending')
                                        <div class="inline-flex gap-2">
                                            <form method="POST" action="{{ route('admin.payouts.status', $payout) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="completed">
                                                <button type="submit" class="rounded-lg bg-[#1F4D3A] px-3 py-1.5 text-xs font-semibold text-white hover:bg-[#173b2c]">
                                                    Setujui
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.payouts.status', $payout) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit" class="rounded-lg border border-red-200 bg-[#FCEDEE] px-3 py-1.5 text-xs font-semibold text-[#A32D35] hover:bg-red-100">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-[#58665E]">
                                            {{ $payout->paid_at ? 'Dibayar ' . $payout->paid_at->format('d M Y') : 'Selesai diproses' }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-[#58665E]">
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
