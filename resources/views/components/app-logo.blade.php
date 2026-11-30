@props([
    'sidebar' => false,
])

@if ($sidebar)
    <flux:sidebar.brand name="RentalOutdoor" {{ $attributes }}>
        <x-slot
            name="logo"
            class="flex aspect-square size-8 items-center justify-center rounded-[4px] bg-[#2B3E2F] text-white"
        >
            <x-app-logo-icon class="size-5 text-white" />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="RentalOutdoor" {{ $attributes }}>
        <x-slot
            name="logo"
            class="flex aspect-square size-8 items-center justify-center rounded-[4px] bg-[#2B3E2F] text-white"
        >
            <x-app-logo-icon class="size-5 text-white" />
        </x-slot>
    </flux:brand>
@endif
