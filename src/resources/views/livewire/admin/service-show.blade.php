<div>
    @php
        $st = $service->status->value;
        $badgeService = match ($st) {
            'progress' => 'badge-progress',
            'on_hold' => 'badge-onhold',
            'done' => 'badge-done',
            'picked' => 'badge-picked',
            default => 'badge-waiting',
        };
    @endphp

    <div class="mt-2">
        <a href="{{ route('admin.services.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-label-lg font-semibold text-primary-bright hover:underline"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>{{ __('Kembali ke Antrean') }}</a>
    </div>

    <x-flash-toast />

    <div class="mt-3 flex flex-wrap items-center gap-3">
        <h1 class="text-headline-lg font-bold">{{ __('Service #:id', ['id' => $service->id]) }}</h1>
        <span class="badge {{ $badgeService }}"><span class="dot"></span>{{ $service->status->label() }}</span>
    </div>
    <p class="mt-1 text-body-md text-on-surface-variant">
        @if ($service->queue_number)
            {{ __('Nomor Antrean :n', ['n' => str_pad($service->queue_number, 3, '0', STR_PAD_LEFT)]) }} ·
        @endif
        @if ($service->received_at)
            {{ __('Diterima di toko :waktu', ['waktu' => $service->received_at->format('d M Y, H.i')]) }}
        @else
            {{ __('Barang belum diterima di toko') }}
        @endif
    </p>

    <div class="mt-6 grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_370px]">
        <div class="flex min-w-0 flex-col gap-6">
            <section class="card p-6" aria-label="{{ __('Produk dan customer') }}">
                <h2 class="text-title-md font-semibold">{{ __('Produk & Customer') }}</h2>
                <div class="inset mt-4 flex items-center gap-4 p-4">
                    <span class="icon-box ib-amber-tint size-12 rounded-full"><span class="material-symbols-outlined text-[24px]" aria-hidden="true">construction</span></span>
                    <div class="min-w-0">
                        <p class="font-semibold">{{ $service->product->name }}</p>
                        <p class="text-label-md"><span class="text-on-surface-variant">{{ __('Kode:') }}</span> <span class="font-semibold text-amber">{{ $service->product->code }}</span></p>
                    </div>
                    <span class="ml-auto flex gap-2">
                        <a href="{{ route('admin.products.show', $service->product) }}" wire:navigate class="btn btn-dark btn-sm">{{ __('Detail Produk') }}</a>
                        <a href="{{ route('admin.claims.show', $service->claim) }}" wire:navigate class="btn btn-dark btn-sm">{{ __('Detail Klaim') }}</a>
                    </span>
                </div>
                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('Customer') }}</p><p class="mt-0.5 font-semibold">{{ $service->customer->name }}</p></div>
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('HP / WhatsApp') }}</p><p class="tnum mt-0.5 font-semibold">{{ $service->customer->phone }}</p></div>
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('Teknisi') }}</p><p class="mt-0.5 font-semibold">{{ $service->technician?->name ?? __('Belum ada') }}</p></div>
                    <div class="inset p-4"><p class="text-label-sm text-on-surface-variant">{{ __('Status Saat Ini') }}</p><p class="mt-0.5"><span class="badge {{ $badgeService }}"><span class="dot"></span>{{ $service->status->label() }}</span></p></div>
                    <div class="inset p-4 sm:col-span-2"><p class="text-body-md leading-relaxed"><span class="font-semibold text-amber">{{ __('Keluhan:') }}</span> {{ $service->claim->issue_description }}</p></div>
                </div>
            </section>

            <section class="card p-6" aria-label="{{ __('Status dan antrean') }}">
                <h2 class="text-title-md font-semibold">{{ __('Status & Antrean') }}</h2>
                <div class="mt-4 flex flex-wrap items-center gap-6">
                    @if ($service->queue_number)
                        <div class="rounded-2xl bg-primary-container px-6 py-4 text-center">
                            <p class="text-label-md text-on-primary-container">{{ __('Nomor Antrean') }}</p>
                            <p class="tnum mt-1 text-[36px] font-bold leading-none text-amber">{{ str_pad($service->queue_number, 3, '0', STR_PAD_LEFT) }}</p>
                        </div>
                    @endif
                    <dl class="flex min-w-52 flex-col gap-2 text-body-md">
                        <div class="flex gap-2"><dt class="text-on-surface-variant">{{ __('Diterima di toko:') }}</dt><dd class="tnum font-semibold">{{ $service->received_at?->format('d M Y H:i') ?? __('Belum diterima') }}</dd></div>
                        @if ($service->completed_at)
                            <div class="flex gap-2"><dt class="text-on-surface-variant">{{ __('Selesai dikerjakan:') }}</dt><dd class="tnum font-semibold">{{ $service->completed_at->format('d M Y H:i') }}</dd></div>
                        @endif
                        @if ($service->picked_at)
                            <div class="flex gap-2"><dt class="text-on-surface-variant">{{ $service->pickup_method === 'ekspedisi' ? __('Dikirim via ekspedisi:') : __('Diambil di toko:') }}</dt><dd class="tnum font-semibold">{{ $service->picked_at->format('d M Y H:i') }}</dd></div>
                        @endif
                    </dl>
                </div>
                @if ($service->received_at === null)
                    <x-confirm-action action="receive" title="{{ __('Terima Barang?') }}" message="{{ __('Barang fisiknya sudah diterima di toko? Nomor antrean akan diberikan sekarang.') }}" confirm-label="{{ __('Terima Barang') }}" icon="inventory_2" class="btn btn-primary mt-5 w-full py-3!">{{ __('Terima Barang — Masukkan Antrean') }}</x-confirm-action>
                @endif
            </section>

            @if ($st === 'done')
                <section class="card-brand-border p-6" aria-label="{{ __('Serah terima ke customer') }}">
                    <h2 class="text-title-md font-semibold">{{ __('Serah Terima ke Customer') }}</h2>
                    <p class="mt-2 text-body-md text-on-surface-variant">{{ __('Service sudah selesai dikerjakan. Catat bagaimana barang kembali ke customer:') }}</p>
                    <div class="mt-4 flex flex-col gap-3">
                        <x-confirm-action action="markPicked" :args="['toko']" title="{{ __('Diambil di Toko?') }}" message="{{ __('Customer mengambil barangnya langsung di toko sekarang?') }}" confirm-label="{{ __('Ya, Diambil') }}" icon="storefront" class="btn btn-primary w-full py-3!"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">storefront</span>{{ __('Diambil di Toko') }}</x-confirm-action>
                        <x-confirm-action action="markPicked" :args="['ekspedisi']" title="{{ __('Kirim via Ekspedisi?') }}" message="{{ __('Barang dikirim ke customer via ekspedisi?') }}" confirm-label="{{ __('Ya, Kirim') }}" icon="local_shipping" class="btn btn-dark w-full py-3!"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">local_shipping</span>{{ __('Dikirim via Ekspedisi') }}</x-confirm-action>
                    </div>
                </section>
            @endif

            @if (! empty($proxyTargets))
                <section class="card p-6" aria-label="{{ __('Ubah status atas nama teknisi') }}">
                    <h2 class="text-title-md font-semibold">{{ __('Ubah Status atas Nama Teknisi (Proxy)') }}</h2>
                    <div class="mt-4 flex flex-col gap-4">
                        <div>
                            <label for="proxy-teknisi" class="text-label-md text-on-surface-variant">{{ __('Teknisi yang diwakilkan') }}</label>
                            <div class="relative mt-2">
                                <select id="proxy-teknisi" wire:model="proxyTechnicianId" class="input appearance-none pr-11 @error('proxyTechnicianId') input-error @enderror">
                                    <option value="">{{ __('— Pilih teknisi —') }}</option>
                                    @foreach ($technicians as $technician)
                                        <option value="{{ $technician->id }}">{{ $technician->name }}</option>
                                    @endforeach
                                </select>
                                <span class="material-symbols-outlined pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">expand_more</span>
                            </div>
                            @error('proxyTechnicianId') <p class="mt-2 text-label-md font-medium text-error">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="proxy-catatan" class="text-label-md text-on-surface-variant">{{ __('Catatan (opsional)') }}</label>
                            <textarea id="proxy-catatan" rows="2" wire:model="proxyNotes" class="input mt-2"></textarea>
                        </div>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($proxyTargets as $target)
                                <button type="button" wire:click="proxyTransition('{{ $target->value }}')" class="btn btn-primary">{{ $target->label() }}</button>
                            @endforeach
                        </div>
                        <p class="text-label-md text-on-surface-variant">{{ __('Aksi ini tercatat di riwayat sebagai Anda yang menekan, atas nama teknisi yang dipilih.') }}</p>
                    </div>
                </section>
            @endif
        </div>

        <section class="card p-5" aria-label="{{ __('Riwayat status') }}">
            <h2 class="text-title-sm font-semibold">{{ __('Riwayat Status') }}</h2>
            @if ($service->statusHistories->isEmpty())
                <p class="mt-3 text-body-md text-on-surface-variant">{{ __('Belum ada riwayat. Riwayat mulai tercatat sejak barang diterima.') }}</p>
            @else
                <div class="mt-4 flex flex-col gap-4">
                    @foreach ($service->statusHistories->sortByDesc('created_at') as $history)
                        @php
                            $ke = $history->to_status->value;
                            $badgeKe = match ($ke) { 'progress' => 'badge-progress', 'on_hold' => 'badge-onhold', 'done' => 'badge-done', 'picked' => 'badge-picked', default => 'badge-waiting' };
                            $dari = $history->from_status?->value;
                            $badgeDari = $dari ? match ($dari) { 'progress' => 'badge-progress', 'on_hold' => 'badge-onhold', 'done' => 'badge-done', 'picked' => 'badge-picked', default => 'badge-waiting' } : null;
                        @endphp
                        <div class="flex gap-3">
                            <span class="mt-1.5 size-2.5 flex-none rounded-full bg-primary-bright" aria-hidden="true"></span>
                            <div class="min-w-0 text-body-md">
                                <p class="flex flex-wrap items-center gap-1.5">
                                    @if ($history->from_status)
                                        <span class="badge {{ $badgeDari }}"><span class="dot"></span>{{ $history->from_status->label() }}</span>
                                        <span class="material-symbols-outlined text-[16px] text-on-surface-variant" aria-hidden="true">arrow_forward</span>
                                    @endif
                                    <span class="badge {{ $badgeKe }}"><span class="dot"></span>{{ $history->to_status->label() }}</span>
                                </p>
                                <p class="tnum mt-1 text-label-md text-on-surface-variant">
                                    {{ $history->created_at->format('d M Y H:i') }} · {{ __('oleh :nama', ['nama' => $history->changer->name]) }}
                                    @if ($history->onBehalfOf)
                                        {{ __('atas nama :nama', ['nama' => $history->onBehalfOf->name]) }}
                                    @endif
                                </p>
                                @if ($history->notes)
                                    <p class="mt-1 text-on-surface-variant">{{ $history->notes }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>
