<x-customer title="Toko Rental — RentalOutdoor">
    <div class="mx-auto max-w-[1360px] space-y-8 px-5 py-12 sm:px-8 lg:px-12">
        <header class="border-b border-[#E4DDD2] pb-6">
            <h1 class="font-serif text-4xl font-normal tracking-[-0.02em] text-[#1C1B18]">
                Penyedia rental outdoor
            </h1>
            <p class="mt-2 text-sm text-[#66625A]">
                Pilih toko perlengkapan outdoor di dekat lokasi pendakian atau kotamu.
            </p>

            <form method="GET" action="{{ route('customer.tenants.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="flex-1 border-b border-[#1C1B18] pb-2">
                    <input
                        type="text"
                        name="q"
                        value="{{ $search ?? '' }}"
                        placeholder="Cari nama toko atau alamat..."
                        aria-label="Cari nama rental atau alamat"
                        class="w-full bg-transparent py-1 text-sm text-[#1C1B18] placeholder:text-[#9D968A] focus:outline-none"
                    >
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="cursor-pointer rounded-[4px] bg-[#2B3E2F] px-5 py-2 text-sm font-medium text-white hover:bg-[#1F2E22]">
                        Cari
                    </button>
                    @if (! empty($search))
                        <a href="{{ route('customer.tenants.index') }}" class="rounded-[4px] border border-[#D4CBBD] bg-white px-4 py-2 text-sm text-[#66625A] hover:border-[#1C1B18] hover:text-[#1C1B18]">
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </header>

        @if ($tenants->isEmpty())
            <div class="rounded-[4px] border border-[#E4DDD2] bg-white p-12 text-center">
                <p class="font-serif text-lg font-medium text-[#1C1B18]">Toko tidak ditemukan</p>
                <p class="mt-1 text-sm text-[#66625A]">Coba gunakan kata kunci nama atau lokasi lain.</p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($tenants as $tenant)
                    <a href="{{ route('customer.catalog.index', $tenant) }}" class="group flex flex-col">
                        <div class="aspect-[16/10] w-full overflow-hidden rounded-[4px] bg-[#F1ECE3]">
                            <img
                                src="{{ $tenant->displayBannerUrl() }}"
                                alt="Banner {{ $tenant->name }}"
                                loading="lazy"
                                class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-[1.03]"
                            >
                        </div>
                        <div class="mt-4">
                            <h2 class="font-serif text-xl font-medium text-[#1C1B18] transition-colors group-hover:text-[#2B3E2F]">
                                {{ $tenant->name }}
                            </h2>
                            <p class="mt-1 text-sm text-[#66625A]">
                                {{ $tenant->address ?? 'Lokasi tersedia di detail' }}
                            </p>
                            <span class="mt-2 inline-block text-xs font-medium text-[#2B3E2F] group-hover:underline">
                                Lihat katalog &rarr;
                            </span>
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
