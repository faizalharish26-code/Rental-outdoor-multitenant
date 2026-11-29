<div>
    <h1>Laporan Penyewaan & Pencairan Dana Toko</h1>

    @if (session('success'))
        <div>{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <div>
        <p><strong>Total Pendapatan Sewa (Completed):</strong> Rp {{ number_format($totalGrossRevenue, 0, ',', '.') }}</p>
        <p><strong>Total Diajukan / Dicairkan:</strong> Rp {{ number_format($totalRequestedOrPaid, 0, ',', '.') }}</p>
        <p><strong>Saldo Dapat Dicairkan:</strong> Rp {{ number_format($availableBalance, 0, ',', '.') }}</p>
    </div>

    <h2>Ajukan Pencairan Dana (T-04)</h2>
    <form action="{{ route('tenant.payouts.store') }}" method="POST">
        @csrf
        <label for="amount">Nominal Pencairan (Rp)</label>
        <input type="number" name="amount" id="amount" min="10000" max="{{ $availableBalance }}" step="1000" value="{{ old('amount') }}" required>
        <button type="submit" @disabled($availableBalance < 10000)>Ajukan Pencairan</button>
    </form>

    <h2>Riwayat Penyewaan (T-01)</h2>
    <table>
        <thead>
            <tr>
                <th>Order ID (UUID)</th>
                <th>Pelanggan</th>
                <th>Status</th>
                <th>Total</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->name ?? 'Pelanggan' }}</td>
                    <td>{{ $order->status }}</td>
                    <td>Rp {{ number_format((float) ($order->total_amount ?? 0), 0, ',', '.') }}</td>
                    <td>{{ $order->created_at?->format('d M Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $orders->links() }}

    <h2>Riwayat Pencairan Dana</h2>
    <table>
        <thead>
            <tr>
                <th>Kode Referensi</th>
                <th>Nominal</th>
                <th>Status</th>
                <th>Tanggal Dibayar</th>
                <th>Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($payouts as $payout)
                <tr>
                    <td>{{ $payout->reference_code ?? '-' }}</td>
                    <td>Rp {{ number_format((float) $payout->amount, 0, ',', '.') }}</td>
                    <td>{{ $payout->status }}</td>
                    <td>{{ $payout->paid_at?->format('d M Y H:i') ?? '-' }}</td>
                    <td>{{ $payout->created_at?->format('d M Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $payouts->links() }}
</div>