<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-[#F5F1E8] text-[#18231D] antialiased dark:bg-zinc-900 dark:text-zinc-100">
        <div class="flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
            <div class="flex w-full max-w-md flex-col gap-5">
                <a href="{{ route('home') }}" class="flex flex-col items-center gap-2 font-display font-bold tracking-tight text-[#1F4D3A]" wire:navigate>
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#1F4D3A] text-white shadow-sm">
                        <x-app-logo-icon class="size-6 text-white" />
                    </span>
                    <span class="text-xl">RentalOutdoor</span>
                </a>
                <div class="rounded-2xl border border-[#DCE3DB] bg-white p-6 shadow-sm sm:p-8 dark:border-zinc-700 dark:bg-zinc-950">
                    {{ $slot }}
                </div>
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
