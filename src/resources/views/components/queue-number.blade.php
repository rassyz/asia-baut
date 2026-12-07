@props(['number'])

<div {{ $attributes->merge(['class' => 'text-center']) }}>
    <div class="text-[11px] font-semibold tracking-widest text-zinc-500 uppercase dark:text-zinc-400">{{ __('Nomor Antrean') }}</div>
    <div class="text-[32px] leading-tight font-bold text-zinc-900 tabular-nums dark:text-zinc-50">{{ str_pad((string) $number, 3, '0', STR_PAD_LEFT) }}</div>
</div>
