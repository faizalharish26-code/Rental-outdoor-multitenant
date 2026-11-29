<div>
    <a href="{{ route('customer.orders.show', $order) }}">Kembali ke Detail Pesanan</a>

    <h1>Laporkan Kendala / Sengketa Pesanan #{{ $order->id }}</h1>
    <p><strong>Toko:</strong> {{ $order->tenant->name ?? '-' }}</p>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('customer.disputes.store', $order) }}" method="POST">
        @csrf

        <div>
            <label for="order_item_id">Item Terkait (Opsional)</label>
            <select name="order_item_id" id="order_item_id">
                <option value="">-- Seluruh Pesanan / Umum --</option>
                @foreach ($order->items as $item)
                    <option value="{{ $item->id }}" @selected(old('order_item_id') === (string) $item->id)>
                        {{ $item->product->name ?? 'Produk' }} (Qty: {{ $item->quantity }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="reason">Alasan / Ringkasan Kendala</label>
            <input type="text" name="reason" id="reason" value="{{ old('reason') }}" required>
        </div>

        <div>
            <label for="description">Detail Kronologi</label>
            <textarea name="description" id="description" rows="4">{{ old('description') }}</textarea>
        </div>

        <button type="submit">Kirim Laporan Sengketa</button>
    </form>
</div>