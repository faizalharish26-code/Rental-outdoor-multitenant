<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'RentalOutdoor' }}</title>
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
                            class="hidden rounded-lg bg-[#1F4D3A] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#173b2c] sm:inline-flex"
                        >
                            Daftar
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <div class="min-h-screen">
        <main>
            {{ $slot }}
        </main>
    </div>
</body>
</html>
