@props(['variant' => 'primary'])

@php
    // Tombol aksi teknisi (DESIGN.md): tinggi minimum 56px, lebar penuh,
    // teks 16px semibold — dirancang untuk satu ketukan di workshop.
    // Atribut seperti wire:click / type / disabled diteruskan apa adanya.
    $variants = [
        'primary' => 'bg-brand text-white hover:bg-brand-hover dark:bg-orange-500 dark:text-zinc-900 dark:hover:bg-orange-400',
        'secondary' => 'border border-zinc-300 bg-white text-zinc-900 hover:bg-zinc-50 dark:border-zinc-600 dark:bg-zinc-900 dark:text-zinc-50 dark:hover:bg-zinc-800',
        'danger' => 'bg-red-700 text-white hover:bg-red-800',
    ];
    $classes = 'flex min-h-14 w-full items-center justify-center gap-2 rounded-lg px-4 text-base font-semibold transition active:scale-[0.99] disabled:pointer-events-none disabled:opacity-50 '.($variants[$variant] ?? $variants['primary']);
@endphp

<button {{ $attributes->merge(['class' => $classes]) }}>{{ $slot }}</button>
