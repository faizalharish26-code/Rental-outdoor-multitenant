<x-customer title="Daftar Jadi Mitra Toko — RentalOutdoor">
    <main class="mx-auto max-w-3xl space-y-6 p-4 sm:p-8">
        <header>
            <p class="text-xs font-bold uppercase tracking-wider text-[#B45309]">
                Kemitraan RentalOutdoor
            </p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#18231D]">
                Buka Toko Rental Outdoor
            </h1>
            <p class="mt-2 text-sm text-[#58665E]">
                Ajukan toko perlengkapan outdoor milikmu agar dapat tampil di katalog platform setelah diverifikasi Super Admin.
            </p>
        </header>

        @if (session('success'))
            <div role="status" class="rounded-xl border border-emerald-200 bg-[#E7EFE7] p-4 text-sm font-medium text-[#1F4D3A]">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-red-200 bg-[#FCEDEE] p-4 text-sm text-[#A32D35]">
                <ul class="list-disc space-y-1 pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($existingTenant)
            <section class="space-y-4 rounded-2xl border border-[#DCE3DB] bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase text-[#58665E]">Toko Anda</p>
                        <h2 class="mt-1 text-xl font-bold text-[#18231D]">{{ $existingTenant->name }}</h2>
                        <p class="text-sm text-[#58665E]">/{{ $existingTenant->slug }} · {{ $existingTenant->address }}</p>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-bold uppercase {{ $existingTenant->status === 'active' ? 'bg-[#E7EFE7] text-[#1F4D3A]' : 'bg-[#FFF1D9] text-[#B45309]' }}">
                        {{ $existingTenant->status }}
                    </span>
                </div>

                @if ($existingTenant->status === 'active')
                    <p class="text-sm text-[#58665E]">
                        Toko Anda sudah aktif dan tayang di katalog publik. Anda dapat langsung mengelola katalog, inventaris, dan pesanan.
                    </p>
                    <a
                        href="{{ route('tenant.dashboard', $existingTenant) }}"
                        class="inline-flex rounded-lg bg-[#1F4D3A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#173b2c]"
                    >
                        Buka Panel Admin Toko
                    </a>
                @elseif ($existingTenant->status === 'pending')
                    <div class="rounded-xl border border-amber-200 bg-[#FFF1D9] p-4 text-sm text-[#B45309]">
                        Pengajuan toko Anda sedang <strong>menunggu verifikasi Super Admin</strong>. Setelah disetujui, toko akan otomatis tampil di daftar toko publik.
                    </div>
                @else
                    <div class="rounded-xl border border-red-200 bg-[#FCEDEE] p-4 text-sm text-[#A32D35]">
                        Toko Anda saat ini berstatus <strong>{{ $existingTenant->status }}</strong>. Silakan hubungi admin platform untuk informasi lebih lanjut.
                    </div>
                @endif
            </section>
        @else
            <form method="POST" action="{{ route('partner.store') }}" class="space-y-5 rounded-2xl border border-[#DCE3DB] bg-white p-6 shadow-sm">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-[#18231D]">Nama toko outdoor</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        required
                        value="{{ old('name') }}"
                        placeholder="Contoh: Prau Basecamp Outdoor"
                        class="mt-1 block w-full rounded-lg border border-[#C8D3C9] bg-[#F5F1E8] px-3 py-2.5 text-sm text-[#18231D] focus:border-[#1F4D3A] focus:bg-white focus:outline-none"
                    >
                </div>

                <div>
                    <label for="address" class="block text-sm font-semibold text-[#18231D]">Alamat lengkap &amp; kota</label>
                    <textarea
                        id="address"
                        name="address"
                        rows="3"
                        required
                        placeholder="Jl. Raya Dieng KM 12, Wonosobo"
                        class="mt-1 block w-full rounded-lg border border-[#C8D3C9] bg-[#F5F1E8] px-3 py-2.5 text-sm text-[#18231D] focus:border-[#1F4D3A] focus:bg-white focus:outline-none"
                    >{{ old('address') }}</textarea>
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-[#18231D]">Deskripsi toko (opsional)</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        placeholder="Ceritakan keunggulan dan jenis perlengkapan yang disewakan..."
                        class="mt-1 block w-full rounded-lg border border-[#C8D3C9] bg-[#F5F1E8] px-3 py-2.5 text-sm text-[#18231D] focus:border-[#1F4D3A] focus:bg-white focus:outline-none"
                    >{{ old('description') }}</textarea>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="opening_hours" class="block text-sm font-semibold text-[#18231D]">Jam buka (opsional)</label>
                        <input
                            id="opening_hours"
                            name="opening_hours"
                            type="text"
                            placeholder="08:00"
                            value="{{ old('opening_hours') }}"
                            class="mt-1 block w-full rounded-lg border border-[#C8D3C9] bg-[#F5F1E8] px-3 py-2.5 text-sm text-[#18231D] focus:border-[#1F4D3A] focus:bg-white focus:outline-none"
                        >
                    </div>
                    <div>
                        <label for="closing_hours" class="block text-sm font-semibold text-[#18231D]">Jam tutup (opsional)</label>
                        <input
                            id="closing_hours"
                            name="closing_hours"
                            type="text"
                            placeholder="21:00"
                            value="{{ old('closing_hours') }}"
                            class="mt-1 block w-full rounded-lg border border-[#C8D3C9] bg-[#F5F1E8] px-3 py-2.5 text-sm text-[#18231D] focus:border-[#1F4D3A] focus:bg-white focus:outline-none"
                        >
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-[#E7EFE7] px-4 py-2.5 text-sm font-semibold text-[#1F4D3A] hover:bg-[#d7e5d7]">
                        Batal
                    </a>
                    <button type="submit" class="rounded-lg bg-[#1F4D3A] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#173b2c]">
                        Kirim Pengajuan Mitra
                    </button>
                </div>
            </form>
        @endif
    </main>
</x-customer>
