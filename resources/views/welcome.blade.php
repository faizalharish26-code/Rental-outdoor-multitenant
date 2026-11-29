<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>RentalOutdoor — Temukan Toko Outdoor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Work+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F1E8] font-sans text-[#18231D] antialiased">
    <header class="border-b border-[#DCE3DB] bg-white">
        <div class="mx-auto flex h-[76px] max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="text-lg font-bold tracking-wide text-[#1F4D3A]">
                RENTALOUTDOOR
            </a>

            <nav class="hidden items-center gap-6 text-sm font-medium text-[#58665E] sm:flex">
                <a href="{{ route('customer.tenants.index') }}" class="hover:text-[#1F4D3A]">
                    Jelajahi toko
                </a>
                @auth
                    <a href="{{ route('customer.orders.index') }}" class="hover:text-[#1F4D3A]">
                        Pesanan saya
                    </a>
                @endauth
            </nav>

            <div class="flex items-center gap-2">
                @auth
                    <a
                        href="{{ route('dashboard') }}"
                        class="rounded-lg bg-[#E7EFE7] px-4 py-2.5 text-sm font-semibold text-[#1F4D3A] hover:bg-[#d7e5d7]"
                    >
                        Dashboard
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="rounded-lg bg-[#E7EFE7] px-4 py-2.5 text-sm font-semibold text-[#1F4D3A] hover:bg-[#d7e5d7]"
                    >
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a
                            href="{{ route('register') }}"
                            class="rounded-lg bg-[#1F4D3A] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#173b2c]"
                        >
                            Daftar
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-7xl space-y-8 px-4 py-10 sm:px-6 lg:px-8">
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-[#18231D] sm:text-4xl">
                Temukan toko outdoor
            </h1>
            <p class="mt-2 text-sm text-[#58665E] sm:text-base">
                Petualangan dimulai dari perlengkapan yang tepat.
            </p>
        </div>

        <section class="relative overflow-hidden rounded-2xl bg-[#1F4D3A] p-7 text-white shadow-sm sm:p-10">
            <div class="relative z-10 max-w-xl space-y-3">
                <h2 class="text-3xl font-bold leading-tight sm:text-4xl">
                    Pergi lebih jauh.<br>Bawa yang kamu perlu.
                </h2>
                <p class="text-sm text-[#D8E9D9] sm:text-base">
                    Sewa dari toko lokal terverifikasi. Harga harian dan deposit transparan.
                </p>
                <div class="pt-3">
                    <a
                        href="{{ route('customer.tenants.index') }}"
                        class="inline-flex items-center rounded-lg bg-[#E7EFE7] px-5 py-2.5 text-sm font-bold text-[#1F4D3A] hover:bg-white"
                    >
                        Lihat semua toko
                    </a>
                </div>
            </div>

            <svg
                aria-hidden="true"
                viewBox="0 0 320 180"
                class="pointer-events-none absolute -bottom-2 right-4 hidden h-44 w-72 opacity-85 md:block"
            >
                <polygon points="30,175 140,35 280,175" fill="#79967C" />
                <polygon points="150,175 215,85 285,175" fill="#37654E" />
            </svg>
        </section>

        <section class="rounded-2xl border border-[#DCE3DB] bg-white p-5 shadow-sm sm:p-6">
            <form method="GET" action="{{ route('customer.tenants.index') }}" class="space-y-3">
                <label for="q" class="block text-sm font-bold text-[#18231D]">
                    Cari toko atau kota
                </label>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <input
                        id="q"
                        name="q"
                        type="text"
                        placeholder="Contoh: Bandung, Yogyakarta, Merbabu, Eiger..."
                        class="flex-1 rounded-lg border border-[#C8D3C9] bg-[#F5F1E8] px-4 py-3 text-sm text-[#18231D] placeholder:text-[#58665E] focus:border-[#1F4D3A] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#1F4D3A]/20"
                    >
                    <button
                        type="submit"
                        class="rounded-lg bg-[#1F4D3A] px-8 py-3 text-sm font-bold text-white hover:bg-[#173b2c]"
                    >
                        Cari
                    </button>
                </div>
            </form>
        </section>

        <section class="grid gap-5 sm:grid-cols-3">
            <div class="rounded-xl border border-[#DCE3DB] bg-white p-5">
                <span class="inline-flex rounded-full bg-[#E7EFE7] px-3 py-1 text-xs font-bold text-[#1F4D3A]">
                    Multi-Tenant
                </span>
                <h3 class="mt-3 text-lg font-bold text-[#18231D]">Pilih Toko Terdekat</h3>
                <p class="mt-1 text-sm text-[#58665E]">
                    Jelajahi katalog perlengkapan dari berbagai toko outdoor lokal yang terverifikasi.
                </p>
            </div>

            <div class="rounded-xl border border-[#DCE3DB] bg-white p-5">
                <span class="inline-flex rounded-full bg-[#FFF1D9] px-3 py-1 text-xs font-bold text-[#B45309]">
                    Reservasi Real-Time
                </span>
                <h3 class="mt-3 text-lg font-bold text-[#18231D]">Unit Fisik Terlacak</h3>
                <p class="mt-1 text-sm text-[#58665E]">
                    Setiap unit inventaris dicek ketersediaannya sesuai tanggal sewa dan kondisi pengembalian.
                </p>
            </div>

            <div class="rounded-xl border border-[#DCE3DB] bg-white p-5">
                <span class="inline-flex rounded-full bg-[#E7EFE7] px-3 py-1 text-xs font-bold text-[#1F4D3A]">
                    Transparan
                </span>
                <h3 class="mt-3 text-lg font-bold text-[#18231D]">Biaya &amp; DP Jelas</h3>
                <p class="mt-1 text-sm text-[#58665E]">
                    Rincian tarif harian, uang muka (DP), dan riwayat pesanan selalu dapat dipantau pelanggan.
                </p>
            </div>
        </section>
    </main>
</body>
</html>
