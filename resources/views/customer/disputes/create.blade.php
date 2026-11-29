<x-layouts::app :title="'Laporkan Kendala — ' . $order->order_number">
    <main class="mx-auto max-w-3xl space-y-6 p-4 sm:p-8">
        <a href="{{ route('customer.orders.show', $order) }}" class="inline-flex items-center text-sm font-semibold text-[#1F4D3A] hover:underline">
            &larr; Kembali ke Detail Pesanan
        </a>

        <header>
            <p class="text-xs font-bold uppercase tracking-wider text-[#B45309]">{{ $order->tenant->name ?? '-' }}</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#18231D]">Laporkan Kendala / Sengketa</h1>
            <p class="mt-1 text-sm text-[#58665E]">Pesanan {{ $order->order_number }} — jelaskan kendala agar dapat ditindaklanjuti toko.</p>
        </header>

        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-red-200 bg-[#FCEDEE] p-4 text-sm text-[#A32D35]">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('customer.disputes.store', $order) }}" method="POST" class="space-y-5 rounded-2xl border border-[#DCE3DB] bg-white p-6 shadow-sm">
            @csrf

            <div>
                <label for="order_item_id" class="block text-sm font-semibold text-[#18231D]">Item Terkait (Opsional)</label>
                <select name="order_item_id" id="order_item_id" class="mt-1 block w-full rounded-lg border border-[#C8D3C9] bg-[#F5F1E8] px-3 py-2.5 text-sm text-[#18231D] focus:border-[#1F4D3A] focus:bg-white focus:outline-none">
                    <option value="">-- Seluruh Pesanan / Umum --</option>
                    @foreach ($order->items as $item)
                        <option value="{{ $item->id }}" @selected(old('order_item_id') === (string) $item->id)>
                            {{ $item->product->name ?? 'Produk' }} (Qty: {{ $item->quantity }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="reason" class="block text-sm font-semibold text-[#18231D]">Alasan / Ringkasan Kendala</label>
                <input type="text" name="reason" id="reason" value="{{ old('reason') }}" required placeholder="Contoh: Ritsleting tenda macet saat diterima" class="mt-1 block w-full rounded-lg border border-[#C8D3C9] bg-[#F5F1E8] px-3 py-2.5 text-sm text-[#18231D] focus:border-[#1F4D3A] focus:bg-white focus:outline-none">
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-[#18231D]">Detail Kronologi</label>
                <textarea name="description" id="description" rows="4" class="mt-1 block w-full rounded-lg border border-[#C8D3C9] bg-[#F5F1E8] px-3 py-2.5 text-sm text-[#18231D] focus:border-[#1F4D3A] focus:bg-white focus:outline-none">{{ old('description') }}</textarea>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('customer.orders.show', $order) }}" class="rounded-lg bg-[#E7EFE7] px-4 py-2.5 text-sm font-semibold text-[#1F4D3A] hover:bg-[#d7e5d7]">
                    Batal
                </a>
                <button type="submit" class="rounded-lg bg-[#1F4D3A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#173b2c]">
                    Kirim Laporan Sengketa
                </button>
            </div>
        </form>
    </main>
</x-layouts::app>
