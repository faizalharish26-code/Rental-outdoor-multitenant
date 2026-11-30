<x-customer :title="'Beri Ulasan — ' . $order->order_number">
    <div class="mx-auto max-w-3xl space-y-6 px-5 py-12 sm:px-8">
        <a href="{{ route('customer.orders.show', $order) }}" class="inline-flex items-center text-xs font-medium text-[#66625A] hover:text-[#1C1B18]">
            &larr; Kembali ke detail pesanan
        </a>

        <header class="border-b border-[#E4DDD2] pb-5">
            <p class="text-xs font-medium text-[#9A4A28]">{{ $order->tenant->name ?? '-' }}</p>
            <h1 class="mt-1 font-serif text-3xl font-normal tracking-[-0.02em] text-[#1C1B18]">Beri ulasan</h1>
            <p class="mt-1 text-sm text-[#66625A]">Pesanan {{ $order->order_number }} — bagikan pengalamanmu menyewa perlengkapan ini.</p>
        </header>

        @if ($errors->any())
            <div role="alert" class="rounded-[4px] border border-[#9A4A28]/40 bg-[#FDF6EE] p-4 text-sm text-[#9A4A28]">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('customer.reviews.store', $order) }}" method="POST" class="space-y-5 rounded-[4px] border border-[#E4DDD2] bg-white p-6">
            @csrf

            <div>
                <label for="order_item_id" class="block text-xs font-medium text-[#66625A]">Pilih item pesanan</label>
                <select name="order_item_id" id="order_item_id" required class="mt-1.5 block w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:bg-white focus:outline-none">
                    <option value="">-- Pilih Item --</option>
                    @foreach ($order->items as $item)
                        <option value="{{ $item->id }}" @selected(old('order_item_id') === (string) $item->id)>
                            {{ $item->product->name ?? 'Produk' }} (Qty: {{ $item->quantity }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="rating" class="block text-xs font-medium text-[#66625A]">Rating (1 - 5)</label>
                <select name="rating" id="rating" required class="mt-1.5 block w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:bg-white focus:outline-none">
                    @for ($i = 5; $i >= 1; $i--)
                        <option value="{{ $i }}" @selected((int) old('rating', 5) === $i)>{{ $i }} Bintang</option>
                    @endfor
                </select>
            </div>

            <div>
                <label for="comment" class="block text-xs font-medium text-[#66625A]">Komentar / ulasan</label>
                <textarea name="comment" id="comment" rows="4" placeholder="Ceritakan kondisi alat dan pelayanan toko..." class="mt-1.5 block w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:bg-white focus:outline-none">{{ old('comment') }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('customer.orders.show', $order) }}" class="rounded-[4px] border border-[#D4CBBD] px-4 py-2 text-sm text-[#66625A] hover:border-[#1C1B18] hover:text-[#1C1B18]">
                    Batal
                </a>
                <button type="submit" class="cursor-pointer rounded-[4px] bg-[#2B3E2F] px-5 py-2 text-sm font-medium text-white hover:bg-[#1F2E22]">
                    Kirim ulasan
                </button>
            </div>
        </form>
    </div>
</x-customer>
