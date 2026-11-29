<x-customer title="Katalog Alat — RentalOutdoor">
    <div class="mx-auto max-w-7xl space-y-6 px-4 py-8 sm:px-6 lg:px-8">
        <header>
            <p class="text-xs font-bold uppercase tracking-wider text-[#B45309]">Katalog Global</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#18231D]">
                Semua Perlengkapan Outdoor
            </h1>
            <p class="mt-1 text-sm text-[#58665E]">
                Bandingkan perlengkapan camping &amp; pendakian dari seluruh toko mitra yang aktif.
            </p>
        </header>

        <form method="GET" action="{{ route('customer.catalog.all') }}" class="flex flex-col gap-3 rounded-2xl border border-[#DCE3DB] bg-white p-4 shadow-sm sm:flex-row">
            <input
                type="text"
                name="q"
                value="{{ $search }}"
                placeholder="Cari tenda, carrier, sleeping bag, kompor..."
                class="flex-1 rounded-lg border border-[#C8D3C9] bg-[#F5F1E8] px-4 py-2.5 text-sm text-[#18231D] focus:border-[#1F4D3A] focus:bg-white focus:outline-none"
            >
            <select
                name="tenant_id"
                class="rounded-lg border border-[#C8D3C9] bg-[#F5F1E8] px-4 py-2.5 text-sm text-[#18231D] focus:border-[#1F4D3A] focus:bg-white focus:outline-none sm:w-60"
            >
                <option value="">Semua Toko</option>
                @foreach ($tenants as $tenantOption)
                    <option value="{{ $tenantOption->id }}" @selected($selectedTenantId === (int) $tenantOption->id)>
                        {{ $tenantOption->name }}
                    </option>
                @endforeach
            </select>
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-[#1F4D3A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#173b2c]">
                    Cari
                </button>
                @if ($search !== '' || $selectedTenantId !== null)
                    <a href="{{ route('customer.catalog.all') }}" class="rounded-lg bg-[#E7EFE7] px-4 py-2.5 text-sm font-semibold text-[#1F4D3A] hover:bg-[#d7e5d7]">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        @if ($products->isEmpty())
            <div class="rounded-2xl border border-dashed border-[#C8D3C9] bg-white p-12 text-center">
                <p class="text-base font-bold text-[#18231D]">Belum ada perlengkapan yang cocok</p>
                <p class="mt-1 text-sm text-[#58665E]">Coba ubah kata kunci atau pilih toko lain.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($products as $product)
                    <article class="flex flex-col overflow-hidden rounded-xl border border-[#DCE3DB] bg-white shadow-sm transition hover:shadow-md">
                        @if ($product->primaryImageUrl())
                            <img src="{{ $product->primaryImageUrl() }}" alt="{{ $product->name }}" class="aspect-square w-full object-cover">
                        @else
                            <div class="relative flex aspect-square w-full flex-col justify-end overflow-hidden bg-[#E7EFE7] p-4">
                                <svg aria-hidden="true" viewBox="0 0 240 140" class="absolute inset-x-0 bottom-6 mx-auto h-32 w-full">
                                    <polygon points="20,130 110,25 220,130" fill="#79967C" />
                                    <polygon points="95,130 135,62 175,130" fill="#1F4D3A" />
                                </svg>
                                <span class="relative z-10 text-[10px] font-bold tracking-wider text-[#1F4D3A]">
                                    KOLEKSI CAMPING
                                </span>
                            </div>
                        @endif

                        <div class="flex flex-1 flex-col justify-between p-4">
                            <div>
                                <p class="text-xs font-semibold text-[#B45309]">{{ $product->tenant->name }}</p>
                                <h2 class="mt-1 text-base font-bold text-[#18231D]">
                                    <a href="{{ route('customer.catalog.show', [$product->tenant, $product]) }}" class="hover:text-[#1F4D3A]">
                                        {{ $product->name }}
                                    </a>
                                </h2>
                                @if ($product->category)
                                    <p class="mt-0.5 text-xs text-[#58665E]">{{ $product->category->name }}</p>
                                @endif
                            </div>

                            <div class="mt-4 border-t border-[#DCE3DB] pt-3">
                                <p class="text-sm font-bold text-[#1F4D3A]">
                                    Rp {{ number_format((float) $product->rental_price_per_day, 0, ',', '.') }}
                                    <span class="text-xs font-normal text-[#58665E]">/ hari</span>
                                </p>
                                <a
                                    href="{{ route('customer.catalog.show', [$product->tenant, $product]) }}"
                                    class="mt-3 block w-full rounded-lg bg-[#1F4D3A] px-3 py-2 text-center text-xs font-semibold text-white hover:bg-[#173b2c]"
                                >
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div>
                {{ $products->links() }}
            </div>
        @endif
    </div>
</x-customer>
