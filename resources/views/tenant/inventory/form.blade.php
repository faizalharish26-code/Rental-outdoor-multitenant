<x-layouts::app :title="$unit->exists ? 'Edit unit inventaris' : 'Tambah unit inventaris'">
    <main class="mx-auto max-w-3xl space-y-6 p-4 sm:p-8">
        <header>
            <p class="text-sm font-semibold text-amber-800 dark:text-amber-300">
                {{ $tenant->name }}
            </p>
            <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight">
                {{ $unit->exists ? 'Edit unit inventaris' : 'Tambah unit inventaris' }}
            </h1>
        </header>

        @if ($errors->any())
            <div class="rounded-[4px] border border-red-300 bg-red-50 p-4 text-red-900">
                <p class="font-semibold">Periksa kembali isian berikut:</p>
                <ul class="mt-2 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ $unit->exists
                    ? route('tenant.inventory.update', [$tenant, $unit])
                    : route('tenant.inventory.store', $tenant) }}"
              class="space-y-5 rounded-[4px] border border-[#E4DDD2] bg-white p-5 shadow-sm sm:p-6 dark:border-zinc-700 dark:bg-zinc-950">
            @csrf
            @if ($unit->exists)
                @method('PUT')
            @endif

            <div>
                <label for="product_id" class="mb-1 block font-semibold">Produk</label>
                <select id="product_id" name="product_id" required
                        class="min-h-11 w-full rounded-[4px] border border-zinc-300 bg-white px-3 text-[#1C1B18] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#2B3E2F] dark:border-zinc-600 dark:bg-zinc-900 dark:text-white">
                    <option value="">Pilih produk</option>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}"
                            @selected((string) old('product_id', $unit->product_id) === (string) $product->id)>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="unit_code" class="mb-1 block font-semibold">Kode unit</label>
                <input id="unit_code" name="unit_code" required maxlength="100"
                       value="{{ old('unit_code', $unit->unit_code) }}"
                       placeholder="Contoh: TENDA-2P-001"
                       class="min-h-11 w-full rounded-[4px] border border-zinc-300 bg-white px-3 text-[#1C1B18] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#2B3E2F] dark:border-zinc-600 dark:bg-zinc-900 dark:text-white">
            </div>

            <div>
                <label for="condition" class="mb-1 block font-semibold">Kondisi</label>
                <select id="condition" name="condition" required
                        class="min-h-11 w-full rounded-[4px] border border-zinc-300 bg-white px-3 text-[#1C1B18] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#2B3E2F] dark:border-zinc-600 dark:bg-zinc-900 dark:text-white">
                    @foreach (['good' => 'Baik', 'fair' => 'Cukup', 'damaged' => 'Rusak'] as $value => $label)
                        <option value="{{ $value }}"
                            @selected(old('condition', $unit->condition ?? 'good') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="status" class="mb-1 block font-semibold">Status</label>
                <select id="status" name="status" required
                        class="min-h-11 w-full rounded-[4px] border border-zinc-300 bg-white px-3 text-[#1C1B18] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#2B3E2F] dark:border-zinc-600 dark:bg-zinc-900 dark:text-white">
                    <option value="available"
                        @selected(old('status', $unit->status ?? 'available') === 'available')>
                        Siap disewa
                    </option>
                    @if ($unit->status === 'rented')
                        <option value="rented"
                            @selected(old('status', $unit->status) === 'rented')>
                            Sedang disewa (Walk-in)
                        </option>
                    @endif
                    <option value="maintenance"
                        @selected(old('status', $unit->status) === 'maintenance')>
                        Perawatan
                    </option>
                </select>
            </div>

            <div>
                <label for="maintenance_note" class="mb-1 block font-semibold">
                    Kerusakan / catatan perawatan
                </label>
                <textarea id="maintenance_note" name="maintenance_note" rows="3"
                          class="w-full rounded-[4px] border border-zinc-300 bg-white px-3 py-2 text-[#1C1B18] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#2B3E2F] dark:border-zinc-600 dark:bg-zinc-900 dark:text-white">{{ old('maintenance_note', $unit->maintenance_note) }}</textarea>
                <p class="mt-1 text-sm text-zinc-500">Wajib diisi bila status unit adalah Perawatan.</p>
            </div>

            <div>
                <label for="maintenance_started_at" class="mb-1 block font-semibold">
                    Mulai perawatan
                </label>
                <input id="maintenance_started_at" type="date" name="maintenance_started_at"
                       value="{{ old('maintenance_started_at', $unit->maintenance_started_at?->format('Y-m-d')) }}"
                       class="min-h-11 w-full rounded-[4px] border border-zinc-300 bg-white px-3 text-[#1C1B18] focus-visible:outline focus-visible:outline-2 focus-visible:outline-[#2B3E2F] dark:border-zinc-600 dark:bg-zinc-900 dark:text-white">
            </div>

            <div class="flex flex-wrap gap-3">
                <button class="min-h-11 rounded-[4px] bg-[#2B3E2F] px-4 py-2 font-semibold text-white hover:bg-[#1F2E22]">
                    Simpan
                </button>
                <a href="{{ route('tenant.inventory.index', $tenant) }}"
                   class="inline-flex min-h-11 items-center rounded-[4px] border border-zinc-300 bg-white px-4 py-2 font-semibold text-[#1C1B18] hover:bg-[#F1ECE3] dark:border-zinc-700 dark:bg-zinc-900 dark:text-white">
                    Batal
                </a>
            </div>
        </form>
    </main>
</x-layouts::app>