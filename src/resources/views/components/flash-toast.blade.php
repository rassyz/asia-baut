@props(['type' => 'status'])

@if (session($type))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4500)" x-transition.opacity class="fixed inset-x-4 bottom-20 z-100 flex items-center gap-3 rounded-2xl border border-outline-variant bg-surface-elevated px-4 py-3 shadow-2xl md:inset-x-auto md:bottom-5 md:right-5 md:w-full md:max-w-sm" role="status">
        @if ($type === 'error')
            <span class="icon-box ib-red-tint size-9 shrink-0 rounded-full"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">error</span></span>
        @else
            <span class="icon-box ib-green-tint size-9 shrink-0 rounded-full"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span></span>
        @endif
        <p class="flex-1 text-body-md font-medium">{{ session($type) }}</p>
        <button type="button" @click="show = false" aria-label="{{ __('Tutup pemberitahuan') }}" class="flex size-8 shrink-0 items-center justify-center rounded-full text-on-surface-variant transition hover:text-on-surface">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
        </button>
    </div>
@endif
