<x-layouts::app :title="'Ulasan Pelanggan — ' . $tenant->name">
    <main class="mx-auto max-w-5xl space-y-6 p-4 sm:p-8">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#9A4A28]">{{ $tenant->name }}</p>
                <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight text-[#1C1B18]">Ulasan Pelanggan</h1>
                <p class="mt-1 text-sm text-[#66625A]">Pantau rating dan masukan dari penyewa perlengkapan tokomu.</p>
            </div>
            <div class="rounded-[4px] border border-[#E4DDD2] bg-white px-5 py-3 shadow-sm">
                <p class="text-xs uppercase text-[#66625A]">Rata-rata rating</p>
                <p class="text-2xl font-bold text-[#2B3E2F]">{{ number_format((float) $averageRating, 1) }} / 5.0</p>
            </div>
        </header>

        <section class="overflow-hidden rounded-[4px] border border-[#E4DDD2] bg-white shadow-sm">
            @if ($reviews->isEmpty())
                <div class="p-10 text-center text-sm text-[#66625A]">
                    Belum ada ulasan dari pelanggan untuk toko ini.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#E4DDD2] text-sm">
                        <thead class="bg-[#F1ECE3] text-left text-[#2B3E2F]">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Pelanggan</th>
                                <th class="px-5 py-3 font-semibold">Produk</th>
                                <th class="px-5 py-3 font-semibold">Rating</th>
                                <th class="px-5 py-3 font-semibold">Komentar</th>
                                <th class="px-5 py-3 font-semibold">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4DDD2]">
                            @foreach ($reviews as $review)
                                <tr>
                                    <td class="px-5 py-3.5 font-medium text-[#1C1B18]">{{ $review->user->name ?? 'Pelanggan' }}</td>
                                    <td class="px-5 py-3.5">{{ $review->product->name ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5">
                                        <span class="inline-flex items-center whitespace-nowrap rounded-full bg-[#F1ECE3] px-2.5 py-0.5 text-xs font-bold tabular-nums text-[#2B3E2F]">
                                            {{ $review->rating }} / 5
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-[#66625A]">{{ $review->comment ?: '-' }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-xs tabular-nums text-[#66625A]">{{ $review->created_at?->format('d M Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{ $reviews->links() }}
    </main>
</x-layouts::app>
