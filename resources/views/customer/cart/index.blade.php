<div>
    <h1>Keranjang Sewa</h1>

    @if (session('success'))
        <div>{{ session('success') }}</div>
    @endif

    @if (empty($cart['items']))
        <p>Keranjang sewa masih kosong.</p>
        <a href="{{ route('catalog.index') }}">Jelajahi Katalog</a>
    @else
        <table>
            <thead>
                <tr>
                    <th>Alat</th>
                    <th>Tanggal Sewa</th>
                    <th>Durasi</th>
                    <th>Jumlah</th>
                    <th>Harga / Hari</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cart['items'] as $lineKey => $item)
                    <tr>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['start_date'] }} s/d {{ $item['end_date'] }}</td>
                        <td>{{ $item['days'] }} hari</td>
                        <td>{{ $item['quantity'] }}</td>
                        <td>Rp {{ number_format($item['daily_price'], 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('rental.cart.remove', $lineKey) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p><strong>Total Item:</strong> {{ $summary['total_items'] }}</p>
        <p><strong>Total Estimasi Sewa:</strong> Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}</p>

        <form action="{{ route('rental.cart.clear') }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Kosongkan Keranjang</button>
        </form>

        <a href="{{ route('checkout.index') }}">Lanjut ke Checkout</a>
    @endif
</div>