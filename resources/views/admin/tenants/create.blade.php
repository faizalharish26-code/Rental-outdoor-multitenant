<x-layouts::app title="Daftarkan tenant">
    <main class="mx-auto max-w-3xl space-y-6 p-4 sm:p-8">
        <header>
            <p class="text-sm font-semibold text-amber-800 dark:text-amber-300">
                Super Admin Platform
            </p>
            <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight">
                Daftarkan tenant baru
            </h1>
            <p class="mt-2 text-zinc-600 dark:text-zinc-300">
                Tambahkan toko outdoor baru ke platform dan opsional tautkan akun pemilik awalnya.
            </p>
        </header>

        @if ($errors->any())
            <div
                role="alert"
                class="rounded-[4px] border border-red-300 bg-red-50 p-4 text-red-900 dark:border-red-800 dark:bg-red-950 dark:text-red-100"
            >
                <ul class="list-disc space-y-1 pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            method="POST"
            action="{{ route('admin.tenants.store') }}"
            class="space-y-6 rounded-[4px] border border-zinc-300 p-5 sm:p-6 dark:border-zinc-700"
        >
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium">Nama tenant</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    required
                    value="{{ old('name') }}"
                    placeholder="Contoh: Merbabu Toko Rental Gear"
                    class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                >
            </div>

            <div>
                <label for="slug" class="block text-sm font-medium">Slug URL (opsional)</label>
                <input
                    id="slug"
                    name="slug"
                    type="text"
                    value="{{ old('slug') }}"
                    placeholder="otomatis-dari-nama-jika-kosong"
                    class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                >
            </div>

            <div>
                <label for="address" class="block text-sm font-medium">Alamat lengkap</label>
                <textarea
                    id="address"
                    name="address"
                    rows="3"
                    required
                    class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                >{{ old('address') }}</textarea>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium">Deskripsi (opsional)</label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                >{{ old('description') }}</textarea>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="status" class="block text-sm font-medium">Status awal</label>
                    <select
                        id="status"
                        name="status"
                        class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                    >
                        <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                        <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                        <option value="suspended" @selected(old('status') === 'suspended')>Suspended</option>
                    </select>
                </div>

                <div>
                    <label for="owner_email" class="block text-sm font-medium">Email owner awal (opsional)</label>
                    <input
                        id="owner_email"
                        name="owner_email"
                        type="email"
                        value="{{ old('owner_email') }}"
                        placeholder="owner@example.com"
                        class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                    >
                </div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a
                    href="{{ route('admin.tenants.index') }}"
                    class="rounded-[4px] border border-zinc-300 px-4 py-2 text-sm font-medium hover:bg-zinc-100 dark:border-zinc-700 dark:hover:bg-zinc-800"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-sm font-semibold text-white hover:bg-[#2B3E2F]"
                >
                    Daftarkan tenant
                </button>
            </div>
        </form>
    </main>
</x-layouts::app>
