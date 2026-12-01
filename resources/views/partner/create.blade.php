<x-customer title="Daftar Jadi Mitra Toko — RentalOutdoor">
    <div class="mx-auto max-w-3xl space-y-6 px-5 py-12 sm:px-8">
        <header class="border-b border-[#E4DDD2] pb-6">
            <h1 class="font-serif text-3xl font-normal tracking-[-0.02em] text-[#1C1B18] sm:text-4xl">
                Buka Toko Rental Outdoor
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-[#66625A]">
                Ajukan toko perlengkapan outdoor milikmu agar dapat tampil di direktori publik setelah disetujui.
            </p>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-[4px] border border-[#2B3E2F]/25 bg-white p-4 text-sm text-[#1C1B18]">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-[4px] border border-[#9A4A28]/40 bg-[#FDF6EE] p-4 text-sm text-[#9A4A28]">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($existingTenant)
            <section class="space-y-4 rounded-[4px] border border-[#E4DDD2] bg-white p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs text-[#66625A]">Toko Anda</p>
                        <h2 class="mt-0.5 font-serif text-2xl font-medium text-[#1C1B18]">{{ $existingTenant->name }}</h2>
                        <p class="text-sm text-[#66625A]">/{{ $existingTenant->slug }} &middot; {{ $existingTenant->address }}</p>
                    </div>
                    <span class="rounded-[4px] border px-3 py-1 text-xs font-medium uppercase {{ $existingTenant->status === 'active' ? 'border-[#2B3E2F]/30 bg-[#FAF8F4] text-[#2B3E2F]' : 'border-[#9A4A28]/30 bg-[#FDF6EE] text-[#9A4A28]' }}">
                        {{ $existingTenant->status }}
                    </span>
                </div>

                @if ($existingTenant->status === 'active')
                    <p class="text-sm text-[#66625A]">
                        Toko Anda sudah aktif dan tayang di katalog publik. Anda dapat langsung mengelola katalog, inventaris, dan pesanan.
                    </p>
                    <a
                        href="{{ route('tenant.dashboard', $existingTenant) }}"
                        class="inline-flex rounded-[4px] bg-[#2B3E2F] px-5 py-2.5 text-sm font-medium text-white hover:bg-[#1F2E22]"
                    >
                        Buka Panel Admin Toko
                    </a>
                @elseif ($existingTenant->status === 'pending')
                    <div class="rounded-[4px] border border-[#9A4A28]/30 bg-[#FDF6EE] p-4 text-sm text-[#9A4A28]">
                        Pengajuan toko Anda sedang <strong>menunggu persetujuan</strong>. Setelah disetujui, toko akan otomatis tampil di daftar toko publik.
                    </div>
                @else
                    <div class="rounded-[4px] border border-[#9A4A28]/40 bg-[#FDF6EE] p-4 text-sm text-[#9A4A28]">
                        Toko Anda saat ini berstatus <strong>{{ $existingTenant->status }}</strong>. Silakan hubungi admin platform untuk informasi lebih lanjut.
                    </div>
                @endif
            </section>
        @else
            <form method="POST" action="{{ route('partner.store') }}" class="space-y-5 rounded-[4px] border border-[#E4DDD2] bg-white p-6">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-medium text-[#66625A]">Nama toko outdoor</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        required
                        value="{{ old('name') }}"
                        placeholder="Contoh: Prau Adventure Outdoor"
                        class="mt-1.5 block w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label for="address" class="block text-xs font-medium text-[#66625A]">Alamat lengkap &amp; kota</label>
                    <textarea
                        id="address"
                        name="address"
                        rows="3"
                        required
                        placeholder="Jl. Raya Dieng KM 12, Wonosobo"
                        class="mt-1.5 block w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:bg-white focus:outline-none"
                    >{{ old('address') }}</textarea>
                </div>

                <div>
                    <label for="google_maps_url" class="block text-xs font-medium text-[#66625A]">Link Google Maps toko (opsional)</label>
                    <input
                        id="google_maps_url"
                        name="google_maps_url"
                        type="url"
                        value="{{ old('google_maps_url') }}"
                        placeholder="https://maps.app.goo.gl/... atau https://www.google.com/maps/..."
                        class="mt-1.5 block w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:bg-white focus:outline-none"
                    >
                    <p class="mt-1 text-xs text-[#66625A]">
                        Tempel link bagikan lokasi dari Google Maps agar penyewa mudah menemukan toko Anda.
                    </p>
                </div>

                <div>
                    <label for="description" class="block text-xs font-medium text-[#66625A]">Deskripsi toko (opsional)</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        placeholder="Ceritakan keunggulan dan jenis perlengkapan yang disewakan..."
                        class="mt-1.5 block w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:bg-white focus:outline-none"
                    >{{ old('description') }}</textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="opening_hours" class="block text-xs font-medium text-[#66625A]">Jam buka (opsional)</label>
                        <input
                            id="opening_hours"
                            name="opening_hours"
                            type="text"
                            placeholder="08:00"
                            value="{{ old('opening_hours') }}"
                            class="mt-1.5 block w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:bg-white focus:outline-none"
                        >
                    </div>
                    <div>
                        <label for="closing_hours" class="block text-xs font-medium text-[#66625A]">Jam tutup (opsional)</label>
                        <input
                            id="closing_hours"
                            name="closing_hours"
                            type="text"
                            placeholder="21:00"
                            value="{{ old('closing_hours') }}"
                            class="mt-1.5 block w-full rounded-[4px] border border-[#D4CBBD] bg-[#FAF8F4] px-3.5 py-2.5 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:bg-white focus:outline-none"
                        >
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('dashboard') }}" class="rounded-[4px] border border-[#D4CBBD] px-4 py-2 text-sm text-[#66625A] hover:border-[#1C1B18] hover:text-[#1C1B18]">
                        Batal
                    </a>
                    <button type="submit" class="cursor-pointer rounded-[4px] bg-[#2B3E2F] px-5 py-2 text-sm font-medium text-white hover:bg-[#1F2E22]">
                        Kirim Pengajuan Mitra
                    </button>
                </div>
            </form>
        @endif
    </div>
</x-customer>
