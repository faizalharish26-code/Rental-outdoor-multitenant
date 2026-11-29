<x-layouts::app.sidebar :title="'Profil toko — ' . $tenant->name">
    <main class="mx-auto max-w-3xl space-y-6 p-4 sm:p-8">
        <header>
            <p class="text-sm font-semibold text-amber-800 dark:text-amber-300">
                {{ $tenant->name }}
            </p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight">
                Profil toko
            </h1>
            <p class="mt-2 text-zinc-600 dark:text-zinc-300">
                Perbarui informasi dasar, alamat, dan jam operasional toko outdoor milikmu.
            </p>
        </header>

        @if (session('success'))
            <div
                role="status"
                class="rounded-lg border border-emerald-300 bg-emerald-50 p-4 text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-100"
            >
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div
                role="alert"
                class="rounded-lg border border-red-300 bg-red-50 p-4 text-red-900 dark:border-red-800 dark:bg-red-950 dark:text-red-100"
            >
                Ada data yang perlu diperbaiki. Periksa pesan pada kolom form.
            </div>
        @endif

        <form
            method="POST"
            enctype="multipart/form-data"
            action="{{ route('tenant.profile.update', $tenant) }}"
            class="space-y-6 rounded-xl border border-[#DCE3DB] bg-white p-5 shadow-sm sm:p-6 dark:border-zinc-700 dark:bg-zinc-950"
        >
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium">Nama toko</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    required
                    value="{{ old('name', $tenant->name) }}"
                    class="mt-1 block w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                >
                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-medium">Deskripsi toko</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    class="mt-1 block w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                >{{ old('description', $tenant->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="address" class="block text-sm font-medium">Alamat lengkap</label>
                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    required
                    class="mt-1 block w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                >{{ old('address', $tenant->address) }}</textarea>
                @error('address')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="opening_hours" class="block text-sm font-medium">Jam buka</label>
                    <input
                        id="opening_hours"
                        name="opening_hours"
                        type="text"
                        placeholder="08:00"
                        value="{{ old('opening_hours', $tenant->operational_hours['open'] ?? '') }}"
                        class="mt-1 block w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                    >
                    @error('opening_hours')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="closing_hours" class="block text-sm font-medium">Jam tutup</label>
                    <input
                        id="closing_hours"
                        name="closing_hours"
                        type="text"
                        placeholder="21:00"
                        value="{{ old('closing_hours', $tenant->operational_hours['close'] ?? '') }}"
                        class="mt-1 block w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                    >
                    @error('closing_hours')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="logo" class="block text-sm font-medium">Logo toko (JPG/PNG/WEBP, maks 2 MB)</label>
                    @if ($tenant->logoUrl())
                        <img
                            src="{{ $tenant->logoUrl() }}"
                            alt="Logo {{ $tenant->name }}"
                            class="mt-2 h-16 w-16 rounded-lg border border-[#DCE3DB] object-cover"
                        >
                    @endif
                    <input
                        id="logo"
                        name="logo"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="mt-2 block w-full rounded-lg border border-[#C8D3C9] bg-[#F5F1E8] px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-[#1F4D3A] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white"
                    >
                    @error('logo')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="banner" class="block text-sm font-medium">Banner toko (JPG/PNG/WEBP, maks 2 MB)</label>
                    @if ($tenant->bannerUrl())
                        <img
                            src="{{ $tenant->bannerUrl() }}"
                            alt="Banner {{ $tenant->name }}"
                            class="mt-2 h-16 w-full rounded-lg border border-[#DCE3DB] object-cover"
                        >
                    @endif
                    <input
                        id="banner"
                        name="banner"
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        class="mt-2 block w-full rounded-lg border border-[#C8D3C9] bg-[#F5F1E8] px-3 py-2 text-sm file:mr-3 file:rounded-md file:border-0 file:bg-[#1F4D3A] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white"
                    >
                    @error('banner')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a
                    href="{{ route('tenant.dashboard', $tenant) }}"
                    class="rounded-lg bg-[#E7EFE7] px-4 py-2 text-sm font-semibold text-[#1F4D3A] hover:bg-[#d7e5d7]"
                >
                    Kembali
                </a>
                <button
                    type="submit"
                    class="rounded-lg bg-[#1F4D3A] px-4 py-2 text-sm font-semibold text-white hover:bg-[#173b2c]"
                >
                    Simpan perubahan
                </button>
            </div>
        </form>
    </main>
</x-layouts::app.sidebar>
