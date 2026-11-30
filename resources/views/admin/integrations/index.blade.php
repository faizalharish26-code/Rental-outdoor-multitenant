<x-layouts::app title="Status Integrasi Platform">
    <main class="mx-auto max-w-6xl space-y-6 p-4 sm:p-8">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#B45309]">Super Admin Platform</p>
                <h1 class="mt-1 text-3xl font-bold tracking-tight text-[#18231D]">Status Integrasi</h1>
                <p class="mt-1 text-sm text-[#58665E]">
                    Pemantauan kesiapan layanan inti dan integrasi eksternal platform.
                </p>
            </div>
            <div class="rounded-xl border border-[#DCE3DB] bg-white px-4 py-2 text-xs text-[#58665E] shadow-sm">
                Env: <strong class="uppercase text-[#1F4D3A]">{{ $environment }}</strong> · {{ $appUrl }}
            </div>
        </header>

        <section class="grid gap-4 md:grid-cols-2">
            @foreach ($integrations as $item)
                <article class="rounded-2xl border border-[#DCE3DB] bg-white p-6 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="text-lg font-bold text-[#18231D]">{{ $item['name'] }}</h2>
                        <span class="shrink-0 rounded-full px-3 py-1 text-xs font-bold {{ $item['healthy'] ? 'bg-[#E7EFE7] text-[#1F4D3A]' : 'bg-[#FFF1D9] text-[#B45309]' }}">
                            {{ $item['status'] }}
                        </span>
                    </div>
                    <p class="mt-2 font-mono text-xs text-[#1F4D3A]">{{ $item['detail'] }}</p>
                    <p class="mt-2 text-sm text-[#58665E]">{{ $item['note'] }}</p>
                </article>
            @endforeach
        </section>
    </main>
</x-layouts::app>
