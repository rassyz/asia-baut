@props([
    'action',
    'args' => [],
    'title' => __('Konfirmasi'),
    'message' => '',
    'confirmLabel' => __('Ya, Lanjutkan'),
    'icon' => 'help',
])

<div x-data="{ open: false }" class="contents">
    <button type="button" @click="open = true" {{ $attributes }}>{{ $slot }}</button>

    <div x-show="open" style="display: none" @keydown.escape.window="open = false" class="fixed inset-0 z-100 flex items-center justify-center whitespace-normal p-4" role="dialog" aria-modal="true" aria-label="{{ $title }}">
        <div @click="open = false" class="absolute inset-0 bg-black/70"></div>

        <div class="card relative w-full max-w-sm p-6 text-center shadow-2xl">
            <span class="icon-box ib-amber-tint mx-auto size-13" style="border-radius: 9999px"><span class="material-symbols-outlined text-[26px]" aria-hidden="true">{{ $icon }}</span></span>
            <h3 class="mt-4 text-title-md font-bold">{{ $title }}</h3>
            <p class="mt-2 text-body-md leading-relaxed text-on-surface-variant">{{ $message }}</p>
            <div class="mt-6 grid grid-cols-2 gap-3">
                <button type="button" @click="open = false" class="btn btn-dark w-full py-3!">{{ __('Batal') }}</button>
                <button type="button" @click="open = false; $wire.call('{{ $action }}', ...@js($args))" class="btn btn-primary w-full py-3!">{{ $confirmLabel }}</button>
            </div>
        </div>
    </div>
</div>
