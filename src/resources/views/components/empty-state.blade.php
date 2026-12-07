@props(['icon' => 'inbox', 'title', 'description' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center px-6 py-12 text-center']) }}>
    <flux:icon :icon="$icon" class="size-10 text-zinc-400 dark:text-zinc-500" />

    <p class="mt-4 text-base font-semibold text-zinc-900 dark:text-zinc-50">{{ $title }}</p>

    @if ($description)
        <p class="mt-1 max-w-sm text-sm text-zinc-600 dark:text-zinc-400">{{ $description }}</p>
    @endif

    @if ($slot->isNotEmpty())
        <div class="mt-6">{{ $slot }}</div>
    @endif
</div>
