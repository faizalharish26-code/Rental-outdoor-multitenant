<div>
    <a href="{{ route('my-orders.index') }}">Kembali ke Daftar Pesanan</a>

    <h1>Detail Pesanan #{{ $order->id }}</h1>
    <p><strong>Toko:</strong> {{ $order->tenant->name ?? '-' }}</p>
    <p><strong>Status Pesanan:</strong> {{ $order->status }}</p>

    <h2>Rincian Item</h2>
    <table>
        <thead>
            <tr>
                <th>Item ID (UUID)</th>
                <th>Produk</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->items as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->product->name ?? 'Produk' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>Rp {{ number_format((float) ($item->subtotal ?? 0), 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div>
        @if ($order->status === 'completed')
            <a href="{{ route('reviews.create', ['order' => $order->id]) }}">Beri Ulasan (F-24)</a>
        @endif

        <a href="{{ route('disputes.create', ['order' => $order->id]) }}">Laporkan Kendala / Sengketa (F-25)</a>
    </div>
</div>