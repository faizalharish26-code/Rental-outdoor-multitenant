<div>
    <h1>Ulasan Pelanggan Toko</h1>
    <p><strong>Rata-rata Rating:</strong> {{ number_format($averageRating, 1) }} / 5.0</p>

    @if ($reviews->isEmpty())
        <p>Belum ada ulasan masuk untuk toko ini.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Pelanggan</th>
                    <th>Produk</th>
                    <th>Order ID (UUID)</th>
                    <th>Rating</th>
                    <th>Komentar</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reviews as $review)
                    <tr>
                        <td>{{ $review->user->name ?? 'Pelanggan' }}</td>
                        <td>{{ $review->product->name ?? '-' }}</td>
                        <td>{{ $review->order_id }}</td>
                        <td>{{ $review->rating }} / 5</td>
                        <td>{{ $review->comment ?? '-' }}</td>
                        <td>{{ $review->created_at?->format('d M Y H:i') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $reviews->links() }}
    @endif
</div>