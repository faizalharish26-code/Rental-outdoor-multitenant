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
            action="{{ route('tenant.profile.update', $tenant) }}"
            class="space-y-6 rounded-xl border border-zinc-300 p-5 sm:p-6 dark:border-zinc-700"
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

            <div class="flex items-center justify-end gap-3">
                <a
                    href="{{ route('tenant.dashboard', $tenant) }}"
                    class="rounded-lg border border-zinc-300 px-4 py-2 text-sm font-medium hover:bg-zinc-100 dark:border-zinc-700 dark:hover:bg-zinc-800"
                >
                    Kembali
                </a>
                <button
                    type="submit"
                    class="rounded-lg bg-emerald-800 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700"
                >
                    Simpan perubahan
                </button>
            </div>
        </form>
    </main>
</x-layouts::app.sidebar>
