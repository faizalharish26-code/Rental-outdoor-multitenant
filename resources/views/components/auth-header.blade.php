@props([
    'title',
    'description',
])

<div class="flex w-full flex-col text-left">
    <h1 class="font-serif text-3xl font-normal tracking-[-0.02em] text-[#1C1B18] dark:text-white">{{ $title }}</h1>
    <p class="mt-1.5 text-sm text-[#66625A] dark:text-zinc-400">{{ $description }}</p>
</div>
