@props(['title' => null])

<div {{ $attributes->merge(['class' => 'rounded-xl border border-zinc-200 bg-white p-6 dark:border-zinc-700 dark:bg-zinc-900']) }}>
    @if ($title)
        <h3 class="mb-4 text-base font-semibold text-zinc-900 dark:text-zinc-50">{{ $title }}</h3>
    @endif

    {{ $slot }}
</div>
