<x-customer>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 leading-tight">
            {{ $product->name }} - {{ $tenant->name }}
        </h2>
    </x-slot>

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="mb-6 text-sm text-slate-500">
            <a href="{{ route('customer.tenants.index') }}" class="hover:text-emerald-600">Daftar Rental</a>
            <span class="mx-2">/</span>
            <a href="{{ route('customer.catalog.index', $tenant) }}" class="hover:text-emerald-600">{{ $tenant->name }}</a>
            <span class="mx-2">/</span>
            <span class="font-medium text-slate-900">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
            {{-- Foto Produk --}}
            <div class="aspect-square w-full overflow-hidden rounded-2xl border border-[#DCE3DB] bg-[#E7EFE7]">
                @if ($product->primaryImageUrl())
                    <img
                        src="{{ $product->primaryImageUrl() }}"
                        alt="{{ $product->name }}"
                        class="h-full w-full object-cover"
                    >
                @else
                    <div class="relative flex h-full w-full flex-col justify-end p-6">
                        <svg aria-hidden="true" viewBox="0 0 320 200" class="absolute inset-x-0 bottom-10 mx-auto h-52 w-full">
                            <polygon points="25,190 150,35 295,190" fill="#79967C" />
                            <polygon points="125,190 180,95 235,190" fill="#1F4D3A" />
                        </svg>
                        <span class="relative z-10 text-xs font-bold tracking-wider text-[#1F4D3A]">
                            KOLEKSI CAMPING · {{ strtoupper($tenant->name) }}
                        </span>
                    </div>
                @endif
            </div>

            {{-- Detail Informasi --}}
            <div class="flex flex-col justify-between rounded-2xl border border-[#DCE3DB] bg-white p-6 shadow-sm">
                <div>
                    @if($product->category)
                        <span class="inline-flex items-center rounded-full bg-[#E7EFE7] px-3 py-1 text-xs font-bold text-[#1F4D3A]">
                            {{ $product->category->name }}
                        </span>
                    @endif

                    <h1 class="mt-3 text-2xl font-bold text-[#18231D] sm:text-3xl">{{ $product->name }}</h1>
                    <p class="mt-1 text-sm text-[#58665E]">Disewakan oleh <strong class="text-[#18231D]">{{ $tenant->name }}</strong></p>

                    <div class="mt-6 border-y border-[#DCE3DB] py-4">
                        <p class="text-2xl font-bold text-[#1F4D3A]">
                            Rp {{ number_format($product->rental_price_per_day ?? $product->daily_price ?? $product->price ?? 0, 0, ',', '.') }}
                            <span class="text-sm font-normal text-[#58665E]">/ hari</span>
                        </p>
                        @if (($product->deposit_fee ?? 0) > 0)
                            <p class="mt-1 text-xs text-[#58665E]">
                                Deposit jaminan: Rp {{ number_format($product->deposit_fee, 0, ',', '.') }}
                            </p>
                        @endif
                    </div>

                    <div class="mt-6">
                        <h2 class="text-sm font-semibold text-slate-900">Deskripsi Perlengkapan</h2>
                        <div class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-600">
                            {{ $product->description ?: 'Tidak ada deskripsi tambahan.' }}
                        </div>
                    </div>
                </div>

                {{-- Aksi Sewa & Keranjang --}}
                <div class="mt-8 rounded-xl border border-[#DCE3DB] bg-[#F5F1E8] p-4">
                    @if (session('success'))
                        <div class="mb-3 rounded-lg border border-emerald-200 bg-[#E7EFE7] px-3 py-2 text-xs font-medium text-[#1F4D3A]">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('cart_tenant_conflict'))
                        <div class="mb-3 rounded-lg border border-amber-300 bg-[#FFF1D9] px-3 py-2 text-xs text-[#B45309]">
                            Keranjang sewa Anda saat ini berisi alat dari toko lain. Kosongkan keranjang dulu atau klik tombol di bawah untuk mengganti toko.
                        </div>
                    @endif

                    @auth
                        <p class="text-sm text-[#58665E]">
                            Atur tanggal sewa langsung di halaman checkout atau masukkan dulu ke keranjang sewa.
                        </p>
                        <div class="mt-3 flex flex-col gap-2 sm:flex-row">
                            <a
                                href="{{ route('checkout') }}"
                                class="flex-1 rounded-lg bg-[#1F4D3A] px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-[#173b2c]"
                            >
                                Sewa Sekarang
                            </a>
                            <form
                                action="{{ route('rental.cart.add', $product) }}"
                                method="POST"
                                class="flex-1"
                            >
                                @csrf
                                <input type="hidden" name="quantity" value="1">
                                <input type="hidden" name="start_date" value="{{ now()->toDateString() }}">
                                <input type="hidden" name="end_date" value="{{ now()->addDay()->toDateString() }}">
                                @if (session('cart_tenant_conflict'))
                                    <input type="hidden" name="replace_tenant_cart" value="1">
                                @endif
                                <button
                                    type="submit"
                                    class="w-full rounded-lg bg-[#E7EFE7] px-4 py-2.5 text-sm font-semibold text-[#1F4D3A] transition hover:bg-[#d7e5d7]"
                                >
                                    {{ session('cart_tenant_conflict') ? 'Ganti Keranjang & Tambah' : '+ Masukkan Keranjang' }}
                                </button>
                            </form>
                        </div>
                    @else
                        <p class="text-sm text-[#58665E]">Silakan masuk terlebih dahulu untuk mulai menyewa perlengkapan ini.</p>
                        <div class="mt-3 flex flex-col gap-2 sm:flex-row">
                            <a href="{{ route('login', ['redirect' => url()->current()]) }}" class="flex-1 rounded-lg bg-[#1F4D3A] px-4 py-2.5 text-center text-sm font-semibold text-white hover:bg-[#173b2c]">
                                Masuk untuk Menyewa
                            </a>
                            <a href="{{ route('register') }}" class="flex-1 rounded-lg bg-[#E7EFE7] px-4 py-2.5 text-center text-sm font-semibold text-[#1F4D3A] hover:bg-[#d7e5d7]">
                                Daftar Akun
                            </a>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-customer>