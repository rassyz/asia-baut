<div>
    @php
        $hero = $mine->first(fn ($s) => $s->status->value === 'progress') ?? $mine->first();
        $sisanya = $hero ? $mine->filter(fn ($s) => $s->id !== $hero->id) : $mine;
        $badgeTek = fn ($st) => match ($st) {
            'progress' => 'badge-progress',
            'on_hold' => 'badge-onhold',
            'done' => 'badge-done',
            'picked' => 'badge-picked',
            default => 'badge-waiting',
        };
    @endphp

    <div class="flex flex-wrap items-center gap-3">
        <div class="min-w-52">
            <h1 class="text-headline-lg font-bold">{{ __('Antrean Saya') }}</h1>
            <p class="mt-0.5 text-body-md text-on-surface-variant">{{ __('Pekerjaan service yang menjadi tanggung jawab Anda, urut FCFS.') }}</p>
        </div>
    </div>

    <x-flash-toast />
    <x-flash-toast type="error" />

    <section class="card mt-6 p-5" aria-label="{{ __('Scan QR produk') }}">
        <h2 class="flex items-center gap-2 text-title-sm font-semibold"><span class="material-symbols-outlined text-[20px] text-amber" aria-hidden="true">qr_code_scanner</span>{{ __('Scan QR Produk') }}</h2>
        <form wire:submit="scanQr" class="mt-3 flex flex-col gap-3 sm:flex-row">
            <label class="sr-only" for="scan-qr">{{ __('Tempel hasil scan / link QR') }}</label>
            <input id="scan-qr" type="text" wire:model="scan" placeholder="{{ __('Tempel hasil scan / link QR di sini') }}" autocomplete="off" class="input flex-1 py-3!">
            <button type="submit" class="btn btn-primary py-3!">{{ __('Buka Service dari QR') }}</button>
        </form>
    </section>

    @if ($hero)
        <section class="card-brand-border mt-6 p-6" aria-label="{{ __('Sedang dikerjakan') }}">
            <div class="flex flex-wrap items-center gap-6">
                <div class="rounded-2xl bg-primary-container px-6 py-4 text-center">
                    <p class="text-label-md text-on-primary-container">{{ $hero->status->value === 'progress' ? __('Sedang Dikerjakan') : __('Ditahan') }}</p>
                    <p class="tnum mt-1 text-[40px] font-bold leading-none text-amber">{{ str_pad($hero->queue_number, 3, '0', STR_PAD_LEFT) }}</p>
                </div>
                <div class="min-w-52">
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 class="text-headline-md font-bold">{{ $hero->product->name }}</h2>
                        <span class="badge {{ $badgeTek($hero->status->value) }}"><span class="dot"></span>{{ $hero->status->label() }}</span>
                    </div>
                    <div class="mt-1.5 flex flex-wrap gap-x-4 gap-y-1 text-body-sm text-on-surface-variant">
                        <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">person</span>{{ __('Customer:') }} <span class="font-semibold text-on-surface">{{ $hero->customer->name }}</span></span>
                        <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">schedule</span>{{ __('Diterima :waktu', ['waktu' => $hero->received_at->format('d M, H.i')]) }}</span>
                    </div>
                </div>
                <div class="ml-auto flex flex-wrap gap-3">
                    @if ($hero->status->value === 'progress')
                        <x-confirm-action action="finish" :args="[$hero->id]" title="{{ __('Selesaikan Service?') }}" message="{{ __('Tandai service ini selesai dikerjakan?') }}" confirm-label="{{ __('Ya, Selesai') }}" icon="task_alt" class="btn btn-primary h-12 px-6 text-[15px]"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">check</span>{{ __('Selesai') }}</x-confirm-action>
                        <button type="button" wire:click="hold({{ $hero->id }})" class="btn btn-outline-amber h-12 px-6 text-[15px]"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">pause_circle</span>{{ __('Tahan') }}</button>
                    @else
                        <button type="button" wire:click="resume({{ $hero->id }})" class="btn btn-primary h-12 px-6 text-[15px]"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">play_circle</span>{{ __('Lanjutkan') }}</button>
                        <x-confirm-action action="finish" :args="[$hero->id]" title="{{ __('Selesaikan Service?') }}" message="{{ __('Tandai service ini selesai dikerjakan?') }}" confirm-label="{{ __('Ya, Selesai') }}" icon="task_alt" class="btn btn-outline-plain h-12 px-6 text-[15px]"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">check</span>{{ __('Selesai') }}</x-confirm-action>
                    @endif
                    <a href="{{ route('teknisi.work', $hero) }}" wire:navigate class="btn btn-dark h-12 px-6 text-[15px]">{{ __('Layar Kerja') }}</a>
                </div>
            </div>
            @if ($hero->claim?->issue_description)
                <div class="inset mt-5 flex items-center gap-2.5 px-4 py-3">
                    <span class="material-symbols-outlined shrink-0 text-[20px] text-amber" aria-hidden="true">warning</span>
                    <p class="text-body-md"><span class="font-semibold">{{ __('Keluhan:') }}</span> {{ $hero->claim->issue_description }}</p>
                </div>
            @endif
        </section>
    @else
        <section class="card mt-6 p-6 text-center" aria-label="{{ __('Belum ada pekerjaan') }}">
            <span class="material-symbols-outlined text-[36px] text-on-surface-variant" aria-hidden="true">handyman</span>
            <p class="mt-2 font-semibold">{{ __('Belum ada yang Anda kerjakan') }}</p>
            <p class="mx-auto mt-1 max-w-sm text-body-sm text-on-surface-variant">{{ __('Ambil pekerjaan dari antrean menunggu di bawah — yang paling atas adalah giliran berikutnya.') }}</p>
        </section>
    @endif

    @if ($sisanya->isNotEmpty())
        <h2 class="mt-8 text-title-md font-semibold">{{ __('Pekerjaan Saya Lainnya') }}</h2>
        <div class="mt-4 flex flex-col gap-4">
            @foreach ($sisanya as $service)
                <article class="card flex flex-wrap items-center gap-5 p-5">
                    <span class="flex size-16 flex-none items-center justify-center rounded-2xl bg-surface-elevated"><span class="tnum text-[22px] font-bold {{ $service->status->value === 'progress' ? 'text-amber' : '' }}">{{ str_pad($service->queue_number, 3, '0', STR_PAD_LEFT) }}</span></span>
                    <div class="min-w-44">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <a href="{{ route('teknisi.work', $service) }}" wire:navigate class="font-bold hover:underline">{{ $service->product->name }}</a>
                            <span class="badge {{ $badgeTek($service->status->value) }}"><span class="dot"></span>{{ $service->status->label() }}</span>
                        </div>
                        <p class="mt-1 text-body-sm text-on-surface-variant">{{ $service->customer->name }} · {{ __('diterima :waktu', ['waktu' => $service->received_at->format('d M, H.i')]) }}</p>
                    </div>
                    <div class="ml-auto flex flex-wrap gap-2.5">
                        @if ($service->status->value === 'progress')
                            <button type="button" wire:click="hold({{ $service->id }})" class="btn btn-outline-amber h-12 px-5">{{ __('Tahan Dulu') }}</button>
                            <x-confirm-action action="finish" :args="[$service->id]" title="{{ __('Selesaikan Service?') }}" message="{{ __('Tandai service ini selesai dikerjakan?') }}" confirm-label="{{ __('Ya, Selesai') }}" icon="task_alt" class="btn btn-primary h-12 px-5">{{ __('Selesai') }}</x-confirm-action>
                        @else
                            <button type="button" wire:click="resume({{ $service->id }})" class="btn btn-primary h-12 px-5">{{ __('Lanjutkan') }}</button>
                            <x-confirm-action action="finish" :args="[$service->id]" title="{{ __('Selesaikan Service?') }}" message="{{ __('Tandai service ini selesai dikerjakan?') }}" confirm-label="{{ __('Ya, Selesai') }}" icon="task_alt" class="btn btn-outline-plain h-12 px-5">{{ __('Selesai') }}</x-confirm-action>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    <h2 class="mt-8 text-title-md font-semibold">{{ __('Menunggu Giliran') }}</h2>
    @if ($waiting->isEmpty())
        <div class="card mt-4 p-6 text-center">
            <span class="material-symbols-outlined text-[36px] text-on-surface-variant" aria-hidden="true">queue</span>
            <p class="mt-2 font-semibold">{{ __('Antrean kosong') }}</p>
            <p class="mx-auto mt-1 max-w-sm text-body-sm text-on-surface-variant">{{ __('Belum ada barang yang menunggu dikerjakan.') }}</p>
        </div>
    @else
        <div class="mt-4 flex flex-col gap-4">
            @foreach ($waiting as $service)
                <article class="card flex flex-wrap items-center gap-5 p-5">
                    <span class="flex size-16 flex-none items-center justify-center rounded-2xl bg-surface-elevated"><span class="tnum text-[22px] font-bold">{{ str_pad($service->queue_number, 3, '0', STR_PAD_LEFT) }}</span></span>
                    <div class="min-w-44 flex-1">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <a href="{{ route('teknisi.work', $service) }}" wire:navigate class="font-bold hover:underline">{{ $service->product->name }}</a>
                            <span class="badge badge-waiting"><span class="dot"></span>{{ $service->status->label() }}</span>
                        </div>
                        <p class="mt-1 text-body-sm text-on-surface-variant">{{ $service->customer->name }} · {{ __('diterima :waktu', ['waktu' => $service->received_at->format('H:i')]) }}</p>
                        @if ($service->claim?->issue_description)
                            <p class="mt-1 line-clamp-2 max-w-xl text-body-sm text-on-surface-variant">{{ $service->claim->issue_description }}</p>
                        @endif
                    </div>
                    <div class="ml-auto">
                        <button type="button" wire:click="start({{ $service->id }})" class="btn btn-primary h-12 px-6 text-[15px]">{{ __('Mulai Kerjakan') }}</button>
                    </div>
                </article>
            @endforeach
        </div>
        @if ($waiting->hasPages())
            <div class="mt-5">{{ $waiting->links('pagination.asia-baut') }}</div>
        @endif
    @endif

    @if ($others->isNotEmpty())
        <h2 class="mt-8 text-title-md font-semibold">{{ __('Dikerjakan Teknisi Lain') }}</h2>
        <section class="card mt-4 p-6">
            <ul class="flex flex-col divide-y divide-outline-variant">
                @foreach ($others as $service)
                    <li class="flex items-center gap-4 py-3">
                        <span class="tnum text-[17px] font-bold text-on-surface-variant">{{ str_pad($service->queue_number, 3, '0', STR_PAD_LEFT) }}</span>
                        <span class="min-w-0 flex-1">
                            <span class="block truncate font-medium">{{ $service->product->name }}</span>
                            <span class="block text-body-sm text-on-surface-variant">{{ $service->technician?->name ?? __('Belum ada teknisi') }}</span>
                        </span>
                        <span class="badge {{ $badgeTek($service->status->value) }}"><span class="dot"></span>{{ $service->status->label() }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif

    <div class="inset mt-6 flex items-center gap-2.5 px-5 py-3.5">
        <span class="material-symbols-outlined shrink-0 text-[20px] text-amber" aria-hidden="true">info</span>
        <p class="text-body-md text-on-surface-variant">{{ __('Ambil pekerjaan sesuai urutan antrean. Teknisi tidak memvalidasi klaim dan tidak menambah produk — itu tugas Admin.') }}</p>
    </div>
</div>
