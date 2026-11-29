<x-customer title="Temukan Toko — RentalOutdoor">
    <div class="mx-auto max-w-7xl space-y-8 px-4 py-8 sm:px-6 lg:px-8">
        <header>
            <p class="text-xs font-bold uppercase tracking-wider text-[#B45309]">Mitra Terverifikasi</p>
            <h1 class="mt-1 font-display text-3xl font-bold tracking-tight text-[#18231D]">
                Temukan Penyedia Rental Outdoor
            </h1>
            <p class="mt-1 text-sm text-[#58665E]">
                Pilih penyedia perlengkapan outdoor terpercaya di dekat lokasi pendakian atau kotamu.
            </p>
        </header>

        {{-- Form Pencarian Tenant --}}
        <form method="GET" action="{{ route('customer.tenants.index') }}" class="flex flex-col gap-3 rounded-2xl border border-[#DCE3DB] bg-white p-4 shadow-sm sm:flex-row">
            <input
                type="text"
                name="q"
                value="{{ $search ?? '' }}"
                placeholder="Cari nama rental atau alamat..."
                aria-label="Cari nama rental atau alamat"
                class="w-full flex-1 rounded-lg border border-[#C8D3C9] bg-[#F5F1E8] px-4 py-2.5 text-sm text-[#18231D] focus:border-[#1F4D3A] focus:bg-white focus:outline-none"
            >
            <div class="flex gap-2">
                <button type="submit" class="rounded-lg bg-[#1F4D3A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#173b2c]">
                    Cari Rental
                </button>
                @if (! empty($search))
                    <a href="{{ route('customer.tenants.index') }}" class="rounded-lg bg-[#E7EFE7] px-4 py-2.5 text-sm font-semibold text-[#1F4D3A] hover:bg-[#d7e5d7]">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Grid Tenant --}}
        @if ($tenants->isEmpty())
            <div class="rounded-2xl border border-dashed border-[#C8D3C9] bg-white p-12 text-center shadow-sm">
                <p class="text-base font-bold text-[#18231D]">Penyedia rental tidak ditemukan</p>
                <p class="mt-1 text-sm text-[#58665E]">Coba gunakan kata kunci nama atau lokasi lain.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($tenants as $tenant)
                    <a href="{{ route('customer.catalog.index', $tenant) }}" class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-[#DCE3DB] bg-white shadow-sm transition hover:border-[#1F4D3A] hover:shadow-md">
                        <div>
                            @if ($tenant->bannerUrl())
                                <img src="{{ $tenant->bannerUrl() }}" alt="Banner {{ $tenant->name }}" class="h-40 w-full object-cover">
                            @else
                                <div class="relative flex h-40 w-full flex-col justify-end overflow-hidden bg-[#E7EFE7] p-4">
                                    <svg aria-hidden="true" viewBox="0 0 240 120" class="absolute inset-x-0 bottom-4 mx-auto h-28 w-full">
                                        <polygon points="20,115 110,20 220,115" fill="#79967C" />
                                        <polygon points="90,115 130,55 170,115" fill="#1F4D3A" />
                                    </svg>
                                    <span class="relative z-10 text-[10px] font-bold tracking-wider text-[#1F4D3A]">
                                        KOLEKSI CAMPING
                                    </span>
                                </div>
                            @endif

                            <div class="p-5">
                                <span class="inline-flex items-center rounded-full bg-[#E7EFE7] px-2.5 py-0.5 text-xs font-bold text-[#1F4D3A]">
                                    Aktif
                                </span>
                                <h2 class="mt-2.5 font-display text-lg font-bold text-[#18231D] group-hover:text-[#1F4D3A]">
                                    {{ $tenant->name }}
                                </h2>
                                <p class="mt-1 text-sm text-[#58665E]">
                                    {{ $tenant->address ?? 'Lokasi tersedia di detail' }}
                                </p>
                            </div>
                        </div>
                        <div class="border-t border-[#DCE3DB] px-5 py-3.5 text-sm font-semibold text-[#1F4D3A]">
                            Lihat Katalog &rarr;
                        </div>
                    </a>
                @endforeach
            </div>

            <div>
                {{ $tenants->links() }}
            </div>
        @endif
    </div>
</x-customer>
