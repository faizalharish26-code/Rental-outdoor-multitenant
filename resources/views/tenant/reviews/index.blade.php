<x-layouts::app.sidebar :title="'Ulasan Pelanggan — ' . $tenant->name">
    <main class="mx-auto max-w-5xl space-y-6 p-4 sm:p-8">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#B45309]">{{ $tenant->name }}</p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#18231D]">Ulasan Pelanggan</h1>
                <p class="mt-1 text-sm text-[#58665E]">Pantau rating dan masukan dari penyewa perlengkapan tokomu.</p>
            </div>
            <div class="rounded-xl border border-[#DCE3DB] bg-white px-5 py-3 shadow-sm">
                <p class="text-xs uppercase text-[#58665E]">Rata-rata rating</p>
                <p class="text-2xl font-bold text-[#1F4D3A]">{{ number_format((float) $averageRating, 1) }} / 5.0</p>
            </div>
        </header>

        <section class="overflow-hidden rounded-2xl border border-[#DCE3DB] bg-white shadow-sm">
            @if ($reviews->isEmpty())
                <div class="p-10 text-center text-sm text-[#58665E]">
                    Belum ada ulasan dari pelanggan untuk toko ini.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#DCE3DB] text-sm">
                        <thead class="bg-[#E7EFE7] text-left text-[#1F4D3A]">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Pelanggan</th>
                                <th class="px-5 py-3 font-semibold">Produk</th>
                                <th class="px-5 py-3 font-semibold">Rating</th>
                                <th class="px-5 py-3 font-semibold">Komentar</th>
                                <th class="px-5 py-3 font-semibold">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#DCE3DB]">
                            @foreach ($reviews as $review)
                                <tr>
                                    <td class="px-5 py-3.5 font-medium text-[#18231D]">{{ $review->user->name ?? 'Pelanggan' }}</td>
                                    <td class="px-5 py-3.5">{{ $review->product->name ?? '-' }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="rounded-full bg-[#E7EFE7] px-2.5 py-0.5 text-xs font-bold text-[#1F4D3A]">
                                            {{ $review->rating }} / 5
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-[#58665E]">{{ $review->comment ?: '-' }}</td>
                                    <td class="px-5 py-3.5 text-xs text-[#58665E]">{{ $review->created_at?->format('d M Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        {{ $reviews->links() }}
    </main>
</x-layouts::app.sidebar>
