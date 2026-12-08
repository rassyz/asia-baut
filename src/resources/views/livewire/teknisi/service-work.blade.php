<div>
    @php
        $stw = $service->status->value;
        $badgeW = match ($stw) {
            'progress' => 'badge-progress',
            'on_hold' => 'badge-onhold',
            'done' => 'badge-done',
            'picked' => 'badge-picked',
            default => 'badge-waiting',
        };
    @endphp

    <div class="mt-2">
        <a href="{{ route('teknisi.queue') }}" wire:navigate class="inline-flex items-center gap-1.5 text-label-lg font-semibold text-primary-bright hover:underline"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>{{ __('Kembali ke Antrean Saya') }}</a>
    </div>

    <x-flash-toast />

    <section class="card-brand-border mt-4 p-6" aria-label="{{ __('Detail pekerjaan') }}">
        <div class="flex flex-wrap items-center gap-6">
            <div class="rounded-2xl bg-primary-container px-6 py-4 text-center">
                <p class="text-label-md text-on-primary-container">{{ __('Nomor Antrean') }}</p>
                <p class="tnum mt-1 text-[40px] font-bold leading-none text-amber">{{ str_pad($service->queue_number, 3, '0', STR_PAD_LEFT) }}</p>
            </div>
            <div class="min-w-52">
                <div class="flex flex-wrap items-center gap-3">
                    <h1 class="text-headline-md font-bold">{{ $service->product->name }}</h1>
                    <span class="badge {{ $badgeW }}"><span class="dot"></span>{{ $service->status->label() }}</span>
                </div>
                <p class="mt-1.5 text-body-sm text-on-surface-variant">{{ $service->product->code }} · {{ $service->customer->name }}</p>
                @if ($service->technician)
                    <p class="mt-0.5 text-body-sm text-on-surface-variant">{{ __('Teknisi: :nama', ['nama' => $service->technician->name]) }}</p>
                @endif
            </div>
        </div>
        <div class="inset mt-5 flex items-start gap-2.5 px-4 py-3">
            <span class="material-symbols-outlined shrink-0 text-[20px] text-amber" aria-hidden="true">warning</span>
            <p class="text-body-md"><span class="font-semibold">{{ __('Keluhan:') }}</span> {{ $service->claim->issue_description }}</p>
        </div>
    </section>

    @if ($takenByOther)
        <p class="mt-6 flex items-center gap-2 rounded-2xl border border-warning/50 bg-primary-container px-4 py-3 text-body-md font-medium text-amber" role="alert">
            <span class="material-symbols-outlined shrink-0 text-[20px]" aria-hidden="true">lock</span>
            {{ __('Service ini sedang ditangani teknisi lain. Statusnya tidak bisa diubah dari akun Anda.') }}
        </p>
    @elseif ($stw === 'done')
        <p class="mt-6 flex items-center gap-2 rounded-2xl border border-success/40 bg-success-container px-4 py-3 text-body-md font-medium text-success" role="status">
            <span class="material-symbols-outlined shrink-0 text-[20px]" aria-hidden="true">check_circle</span>
            {{ __('Service ini sudah selesai dikerjakan. Pengambilan barang diatur oleh Admin.') }}
        </p>
    @else
        <section class="card mt-6 p-6" aria-label="{{ __('Aksi pengerjaan') }}">
            <h2 class="text-title-md font-semibold">{{ __('Aksi') }}</h2>
            <div class="mt-4 flex flex-col gap-3">
                <div>
                    <label for="catatan-kerja" class="text-label-md text-on-surface-variant">{{ __('Catatan (opsional)') }}</label>
                    <textarea id="catatan-kerja" rows="2" wire:model="notes" placeholder="{{ __('mis. menunggu sparepart, baut diganti, dst.') }}" class="input mt-2"></textarea>
                </div>
                @switch($stw)
                    @case('waiting')
                        <button type="button" wire:click="start" class="btn btn-primary w-full py-3.5! text-[15px]">{{ __('Mulai Kerjakan') }}</button>
                        @break
                    @case('progress')
                        <button type="button" wire:click="hold" class="btn btn-outline-amber w-full py-3.5! text-[15px]">{{ __('Tahan Dulu') }}</button>
                        <x-confirm-action action="finish" title="{{ __('Selesaikan Service?') }}" message="{{ __('Tandai service ini selesai dikerjakan?') }}" confirm-label="{{ __('Ya, Selesai') }}" icon="task_alt" class="btn btn-primary w-full py-3.5! text-[15px]">{{ __('Selesai') }}</x-confirm-action>
                        @break
                    @case('on_hold')
                        <button type="button" wire:click="resume" class="btn btn-primary w-full py-3.5! text-[15px]">{{ __('Lanjutkan') }}</button>
                        <x-confirm-action action="finish" title="{{ __('Selesaikan Service?') }}" message="{{ __('Tandai service ini selesai dikerjakan?') }}" confirm-label="{{ __('Ya, Selesai') }}" icon="task_alt" class="btn btn-outline-plain w-full py-3.5! text-[15px]">{{ __('Selesai') }}</x-confirm-action>
                        @break
                @endswitch
            </div>
        </section>
    @endif
</div>
