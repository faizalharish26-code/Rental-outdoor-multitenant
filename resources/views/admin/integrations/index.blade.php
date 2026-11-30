<x-layouts::app title="Status Integrasi Platform">
    <main class="mx-auto max-w-6xl space-y-6 p-4 sm:p-8">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#9A4A28]">Super Admin Platform</p>
                <h1 class="font-serif mt-1 text-3xl font-bold tracking-tight text-[#1C1B18]">Status Integrasi</h1>
                <p class="mt-1 text-sm text-[#66625A]">
                    Pemantauan kesiapan layanan inti dan integrasi eksternal platform.
                </p>
            </div>
            <div class="rounded-[4px] border border-[#E4DDD2] bg-white px-4 py-2 text-xs text-[#66625A] shadow-sm">
                Env: <strong class="uppercase text-[#2B3E2F]">{{ $environment }}</strong> · {{ $appUrl }}
            </div>
        </header>

        <section class="grid gap-4 md:grid-cols-2">
            @foreach ($integrations as $item)
                <article class="rounded-[4px] border border-[#E4DDD2] bg-white p-6 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="text-lg font-bold text-[#1C1B18]">{{ $item['name'] }}</h2>
                        <span class="shrink-0 rounded-full px-3 py-1 text-xs font-bold {{ $item['healthy'] ? 'bg-[#F1ECE3] text-[#2B3E2F]' : 'bg-[#FDF6EE] text-[#9A4A28]' }}">
                            {{ $item['status'] }}
                        </span>
                    </div>
                    <p class="mt-2 font-mono text-xs text-[#2B3E2F]">{{ $item['detail'] }}</p>
                    <p class="mt-2 text-sm text-[#66625A]">{{ $item['note'] }}</p>
                </article>
            @endforeach
        </section>
    </main>
</x-layouts::app>
