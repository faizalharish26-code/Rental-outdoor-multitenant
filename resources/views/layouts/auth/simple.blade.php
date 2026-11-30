<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-[#FAF8F4] font-sans text-[#1C1B18] antialiased dark:bg-zinc-950 dark:text-zinc-100">
        <div class="grid min-h-svh lg:grid-cols-12">
            {{-- Kiri: Foto Editorial Alam (Desktop) --}}
            <aside class="relative hidden flex-col justify-between overflow-hidden bg-[#2B3E2F] p-12 text-white lg:col-span-6 lg:flex">
                <img
                    src="https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1400&q=85"
                    alt="Perkemahan di lereng gunung"
                    class="absolute inset-0 h-full w-full object-cover object-center opacity-70"
                >
                <div class="absolute inset-0 bg-gradient-to-t from-[#1C1B18]/80 via-[#1C1B18]/25 to-[#1C1B18]/35"></div>

                <a href="{{ route('home') }}" class="relative z-10 inline-block font-serif text-2xl font-medium tracking-[-0.02em] text-white" wire:navigate>
                    RentalOutdoor
                </a>

                <div class="relative z-10 max-w-md space-y-3">
                    <p class="font-serif text-3xl leading-[1.18] font-normal text-white">
                        Perlengkapan gunung yang terawat, siap diambil langsung di toko lokal.
                    </p>
                    <p class="text-sm leading-relaxed text-white/80">
                        Cek stok unit fisik secara langsung, atur jadwal sewa, dan kelola pesananmu dalam satu akun.
                    </p>
                </div>
            </aside>

            {{-- Kanan: Form Auth di atas Linen Hangat --}}
            <div class="flex flex-col justify-between px-6 py-8 sm:px-10 lg:col-span-6 lg:px-16">
                <div class="flex items-center justify-between">
                    <a href="{{ route('home') }}" class="font-serif text-xl font-medium tracking-[-0.02em] text-[#1C1B18] lg:invisible" wire:navigate>
                        RentalOutdoor
                    </a>
                    <a href="{{ route('home') }}" class="text-xs font-medium text-[#66625A] transition-colors hover:text-[#1C1B18]">
                        &larr; Kembali ke beranda
                    </a>
                </div>

                <div class="mx-auto my-10 w-full max-w-[420px]">
                    <div class="rounded-[4px] border border-[#E4DDD2] bg-white p-7 sm:p-9 dark:border-zinc-800 dark:bg-zinc-900">
                        {{ $slot }}
                    </div>
                </div>

                <p class="text-center text-xs text-[#66625A]">
                    &copy; {{ date('Y') }} RentalOutdoor — Toko penyewaan perlengkapan outdoor.
                </p>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
