<div>
    <a href="{{ route('my-orders.show', $order) }}">Kembali ke Detail Pesanan</a>

    <h1>Beri Ulasan Pesanan #{{ $order->id }}</h1>
    <p><strong>Toko:</strong> {{ $order->tenant->name ?? '-' }}</p>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('reviews.store', $order) }}" method="POST">
        @csrf

        <div>
            <label for="order_item_id">Pilih Item Pesanan</label>
            <select name="order_item_id" id="order_item_id" required>
                <option value="">-- Pilih Item --</option>
                @foreach ($order->items as $item)
                    <option value="{{ $item->id }}" @selected(old('order_item_id') === (string) $item->id)>
                        {{ $item->product->name ?? 'Produk' }} (Qty: {{ $item->quantity }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="rating">Rating (1 - 5)</label>
            <select name="rating" id="rating" required>
                @for ($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" @selected((int) old('rating', 5) === $i)>{{ $i }} Bintang</option>
                @endfor
            </select>
        </div>

        <div>
            <label for="comment">Komentar / Ulasan</label>
            <textarea name="comment" id="comment" rows="4" placeholder="Ceritakan kondisi alat dan pelayanan toko...">{{ old('comment') }}</textarea>
        </div>

        <button type="submit">Kirim Ulasan</button>
    </form>
</div>