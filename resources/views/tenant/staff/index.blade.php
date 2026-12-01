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

        <section class="rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm sm:p-6 dark:border-zinc-700 dark:bg-zinc-950">
            <h2 class="text-lg font-semibold text-[#1C1B18] dark:text-white">Undang anggota tim</h2>
            <p class="mt-1 text-sm text-[#66625A] dark:text-zinc-400">
                Masukkan email pengguna yang sudah terdaftar di platform untuk diberi akses ke toko ini.
            </p>

            <form
                method="POST"
                action="{{ route('tenant.staff.store', $tenant) }}"
                class="mt-4 grid gap-4 sm:grid-cols-3"
            >
                @csrf

                <div class="sm:col-span-2">
                    <label for="email" class="block text-sm font-medium text-[#1C1B18] dark:text-zinc-200">Email pengguna</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        required
                        placeholder="staf@example.com"
                        value="{{ old('email') }}"
                        class="mt-1 block w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none dark:border-zinc-700 dark:bg-zinc-900 dark:text-white"
                    >
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-[#1C1B18] dark:text-zinc-200">Peran</label>
                    <select
                        id="role"
                        name="role"
                        class="mt-1 block w-full rounded-[4px] border border-[#D4CBBD] bg-white px-3 py-2 text-sm text-[#1C1B18] focus:border-[#2B3E2F] focus:outline-none dark:border-zinc-700 dark:bg-zinc-900 dark:text-white"
                    >
                        <option value="manager" @selected(old('role') === 'manager')>Manager</option>
                        <option value="staff" @selected(old('role', 'staff') === 'staff')>Staff</option>
                        <option value="owner" @selected(old('role') === 'owner')>Owner</option>
                    </select>
                </div>

                <div class="sm:col-span-3 flex justify-end">
                    <button
                        type="submit"
                        class="rounded-[4px] bg-[#2B3E2F] px-4 py-2 text-sm font-semibold text-white hover:bg-[#1F2E22]"
                    >
                        Tambah anggota tim
                    </button>
                </div>
            </form>

            <div class="mt-6 border-t border-[#E4DDD2] pt-5 dark:border-zinc-800">
                <p class="text-xs font-bold uppercase tracking-wider text-[#9A4A28]">Panduan Hak Akses Peran</p>
                <div class="mt-3 grid gap-3 sm:grid-cols-3">
                    <div class="rounded-[4px] border border-[#E4DDD2] bg-[#FAF8F4] p-4 dark:border-zinc-800 dark:bg-zinc-900">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm font-bold text-[#1C1B18] dark:text-white">Owner</span>
                            <span class="inline-flex items-center whitespace-nowrap rounded-full bg-[#2B3E2F] px-2 py-0.5 text-[11px] font-semibold text-white">Akses Penuh</span>
                        </div>
                        <ul class="mt-2.5 space-y-1 text-xs leading-relaxed text-[#66625A] dark:text-zinc-300">
                            <li>• Kelola produk, kategori &amp; inventaris unit</li>
                            <li>• Proses pesanan &amp; cek pengembalian alat</li>
                            <li>• Atur rekening utama &amp; ajukan pencairan dana</li>
                            <li>• Undang &amp; nonaktifkan anggota tim toko</li>
                        </ul>
                    </div>

                    <div class="rounded-[4px] border border-[#E4DDD2] bg-[#FAF8F4] p-4 dark:border-zinc-800 dark:bg-zinc-900">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm font-bold text-[#1C1B18] dark:text-white">Manager</span>
                            <span class="inline-flex items-center whitespace-nowrap rounded-full bg-[#F1ECE3] px-2 py-0.5 text-[11px] font-semibold text-[#2B3E2F]">Operasional &amp; Katalog</span>
                        </div>
                        <ul class="mt-2.5 space-y-1 text-xs leading-relaxed text-[#66625A] dark:text-zinc-300">
                            <li>• Tambah, edit &amp; hapus produk, kategori, dan unit inventaris</li>
                            <li>• Proses pesanan, pengembalian &amp; pantau ulasan</li>
                            <li>• Lihat laporan keuangan (tidak bisa cairkan dana)</li>
                            <li>• Tidak dapat mengelola anggota tim</li>
                        </ul>
                    </div>

                    <div class="rounded-[4px] border border-[#E4DDD2] bg-[#FAF8F4] p-4 dark:border-zinc-800 dark:bg-zinc-900">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-sm font-bold text-[#1C1B18] dark:text-white">Staff</span>
                            <span class="inline-flex items-center whitespace-nowrap rounded-full bg-[#FDF6EE] px-2 py-0.5 text-[11px] font-semibold text-[#9A4A28]">Harian / Kasir</span>
                        </div>
                        <ul class="mt-2.5 space-y-1 text-xs leading-relaxed text-[#66625A] dark:text-zinc-300">
                            <li>• Proses pesanan masuk &amp; serah-terima alat</li>
                            <li>• Cek kondisi unit saat pengembalian &amp; lihat ulasan</li>
                            <li>• Lihat katalog, stok unit &amp; laporan keuangan</li>
                            <li>• Tidak dapat ubah produk/inventaris, cairkan dana, atau kelola tim</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        <section class="overflow-hidden rounded-[4px] border border-[#E4DDD2] bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-950">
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
