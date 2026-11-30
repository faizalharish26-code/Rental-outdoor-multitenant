<x-layouts::app :title="'Tim & akses — ' . $tenant->name">
    <main class="mx-auto max-w-5xl space-y-6 p-4 sm:p-8">
        <header>
            <p class="text-sm font-semibold text-amber-800 dark:text-amber-300">
                {{ $tenant->name }}
            </p>
            <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight">
                Tim &amp; akses staf
            </h1>
            <p class="mt-2 text-zinc-600 dark:text-zinc-300">
                Kelola anggota tim yang dapat mengakses operasional toko ini dan atur status aksesnya.
            </p>
        </header>

        @if (session('success'))
            <div
                role="status"
                class="rounded-[4px] border border-emerald-300 bg-emerald-50 p-4 text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-100"
            >
                {{ session('success') }}
            </div>
        @endif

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

        <section class="rounded-[4px] border border-zinc-300 p-5 sm:p-6 dark:border-zinc-700">
            <h2 class="text-lg font-semibold">Undang anggota tim</h2>
            <p class="mt-1 text-sm text-zinc-600 dark:text-zinc-400">
                Masukkan email pengguna yang sudah terdaftar di platform untuk diberi akses ke toko ini.
            </p>

            <form
                method="POST"
                action="{{ route('tenant.staff.store', $tenant) }}"
                class="mt-4 grid gap-4 sm:grid-cols-3"
            >
                @csrf

                <div class="sm:col-span-2">
                    <label for="email" class="block text-sm font-medium">Email pengguna</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        required
                        placeholder="staf@example.com"
                        value="{{ old('email') }}"
                        class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                    >
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium">Peran</label>
                    <select
                        id="role"
                        name="role"
                        class="mt-1 block w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-sm dark:border-zinc-700 dark:bg-zinc-900"
                    >
                        <option value="manager" @selected(old('role') === 'manager')>Manager</option>
                        <option value="staff" @selected(old('role', 'staff') === 'staff')>Staff</option>
                        <option value="owner" @selected(old('role') === 'owner')>Owner</option>
                    </select>
                </div>

                <div class="sm:col-span-3 flex justify-end">
                    <button
                        type="submit"
                        class="rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-sm font-semibold text-white hover:bg-[#2B3E2F]"
                    >
                        Tambah anggota tim
                    </button>
                </div>
            </form>
        </section>

        <section class="overflow-hidden rounded-[4px] border border-zinc-300 dark:border-zinc-700">
            <div class="border-b border-zinc-200 px-5 py-4 dark:border-zinc-800">
                <h2 class="text-lg font-semibold">Daftar anggota tim</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 text-sm dark:divide-zinc-800">
                    <thead class="bg-zinc-50 text-left dark:bg-zinc-900/50">
                        <tr>
                            <th class="px-5 py-3 font-medium">Nama</th>
                            <th class="px-5 py-3 font-medium">Email</th>
                            <th class="px-5 py-3 font-medium">Peran</th>
                            <th class="px-5 py-3 font-medium">Status akses</th>
                            <th class="px-5 py-3 text-right font-medium">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                        @forelse ($staffMembers as $member)
                            <tr>
                                <td class="px-5 py-3 font-medium">
                                    {{ $member->user?->name ?? '—' }}
                                </td>
                                <td class="px-5 py-3 text-zinc-600 dark:text-zinc-300">
                                    {{ $member->user?->email ?? '—' }}
                                </td>
                                <td class="px-5 py-3 capitalize">
                                    {{ $member->role }}
                                </td>
                                <td class="px-5 py-3">
                                    @if ($member->is_active)
                                        <span class="inline-flex rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-medium text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-zinc-200 px-2.5 py-0.5 text-xs font-medium text-zinc-700 dark:bg-zinc-800 dark:text-zinc-300">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-right">
                                    @if ((int) $member->user_id !== (int) auth()->id())
                                        <form
                                            method="POST"
                                            action="{{ route('tenant.staff.toggle', [$tenant, $member]) }}"
                                            class="inline"
                                        >
                                            @csrf
                                            @method('PATCH')
                                            <button
                                                type="submit"
                                                class="rounded-[4px] border border-zinc-300 px-3 py-1.5 text-xs font-medium hover:bg-zinc-100 dark:border-zinc-700 dark:hover:bg-zinc-800"
                                            >
                                                {{ $member->is_active ? 'Nonaktifkan akses' : 'Aktifkan kembali' }}
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs text-zinc-500">Akun Anda</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-zinc-500">
                                    Belum ada anggota tim yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</x-layouts::app>
