<div>
    @php
        $words = preg_split('/\s+/', trim($customer->name));
        $initials = strtoupper(mb_substr($words[0] ?? '', 0, 1).mb_substr($words[1] ?? '', 0, 1));
    @endphp

    <div class="flex flex-wrap items-center gap-3">
        <div class="min-w-52">
            <h1 class="text-headline-lg font-bold">{{ __('Detail Customer') }}</h1>
            <p class="mt-0.5 text-body-md text-on-surface-variant">{{ __('Profil, data kontak, dan riwayat customer.') }}</p>
        </div>
        <a href="{{ route('admin.customers.index') }}" wire:navigate class="btn btn-dark ml-auto">{{ __('← Semua Customer') }}</a>
    </div>

    <x-flash-toast />

    <section class="card mt-6 flex flex-wrap items-center gap-4 p-6" aria-label="{{ __('Identitas customer') }}">
        <span class="icon-box size-14 flex-none rounded-2xl bg-primary text-title-lg font-bold text-white" aria-hidden="true">{{ $initials }}</span>
        <div class="min-w-0">
            <p class="truncate text-title-lg font-semibold">{{ $customer->name }}</p>
            <p class="tnum mt-0.5 text-body-md text-on-surface-variant">{{ $customer->phone }}@if ($customer->email) · {{ $customer->email }}@endif</p>
        </div>
        <div class="flex flex-wrap gap-2 sm:ml-auto">
            <span class="rounded-full bg-surface-elevated px-3 py-1 text-label-md text-on-surface-variant">{{ __('Terdaftar :tanggal', ['tanggal' => $customer->created_at->format('d M Y')]) }}</span>
            <span class="rounded-full bg-surface-elevated px-3 py-1 text-label-md text-on-surface-variant">{{ __(':n Klaim', ['n' => $claimsCount]) }}</span>
            <span class="rounded-full bg-surface-elevated px-3 py-1 text-label-md text-on-surface-variant">{{ __(':n Service', ['n' => $servicesCount]) }}</span>
        </div>
    </section>

    <div class="mt-6 grid grid-cols-1 items-start gap-6 xl:grid-cols-5">
        <section class="card p-6 xl:col-span-2" aria-label="{{ __('Ubah data customer') }}">
            <h2 class="text-title-md font-semibold">{{ __('Ubah Data Customer') }}</h2>
            <form wire:submit="save" class="mt-4 flex flex-col gap-4">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="nama-customer" class="mb-1.5 block text-label-lg font-medium">{{ __('Nama') }}</label>
                        <input id="nama-customer" type="text" wire:model="name" class="input" autocomplete="name">
                        @error('name') <p class="mt-1.5 text-body-sm text-error">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="hp-customer" class="mb-1.5 block text-label-lg font-medium">{{ __('No. HP') }}</label>
                        <input id="hp-customer" type="tel" wire:model="phone" class="input" autocomplete="tel">
                        @error('phone') <p class="mt-1.5 text-body-sm text-error">{{ $message }}</p> @enderror
                    </div>
                </div>
                <p class="-mt-2 text-body-sm text-on-surface-variant">{{ __('Nomor HP adalah kunci pencocokan klaim berikutnya dari customer ini — pastikan selalu benar.') }}</p>
                <div>
                    <label for="email-customer" class="mb-1.5 block text-label-lg font-medium">{{ __('Email') }} <span class="font-normal text-on-surface-variant">({{ __('opsional') }})</span></label>
                    <input id="email-customer" type="email" wire:model="email" class="input" autocomplete="email">
                    @error('email') <p class="mt-1.5 text-body-sm text-error">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="alamat-customer" class="mb-1.5 block text-label-lg font-medium">{{ __('Alamat') }} <span class="font-normal text-on-surface-variant">({{ __('opsional') }})</span></label>
                    <textarea id="alamat-customer" wire:model="address" rows="3" class="input"></textarea>
                    @error('address') <p class="mt-1.5 text-body-sm text-error">{{ $message }}</p> @enderror
                </div>
                <div class="flex flex-wrap gap-3 border-t border-outline-variant pt-4">
                    <button type="submit" wire:loading.attr="disabled" class="btn btn-primary">
                        <span wire:loading.remove wire:target="save">{{ __('Simpan Perubahan') }}</span>
                        <span wire:loading wire:target="save">{{ __('Menyimpan...') }}</span>
                    </button>
                    <button type="button" wire:click="resetForm" class="btn btn-dark">{{ __('Batalkan') }}</button>
                </div>
            </form>
        </section>

        <div class="flex flex-col gap-6 xl:col-span-3">
            <section class="card p-6" aria-label="{{ __('Klaim customer') }}">
                <h2 class="text-title-md font-semibold">{{ __('Klaim Customer') }}</h2>
                @if ($claims->isEmpty())
                    <p class="mt-3 text-body-md text-on-surface-variant">{{ __('Belum ada klaim.') }}</p>
                @else
                    <ul class="mt-2 flex flex-col divide-y divide-outline-variant">
                        @foreach ($claims as $claim)
                            <li class="flex flex-wrap items-center gap-3 py-3">
                                <div class="min-w-0 flex-1">
                                    <p class="font-semibold">{{ 'KLM-'.str_pad($claim->id, 3, '0', STR_PAD_LEFT) }} — {{ $claim->product->name }}</p>
                                    <p class="text-body-sm text-on-surface-variant">{{ $claim->created_at->format('d M Y H:i') }}</p>
                                </div>
                                <span class="badge {{ match ($claim->status->value) { 'disetujui' => 'badge-disetujui', 'ditolak' => 'badge-ditolak', default => 'badge-menunggu' } }}"><span class="dot"></span>{{ $claim->status->label() }}</span>
                                <a href="{{ route('admin.claims.show', $claim) }}" wire:navigate class="btn btn-dark btn-detail btn-sm">{{ __('Detail →') }}</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>

            <section class="card p-6" aria-label="{{ __('Service customer') }}">
                <h2 class="text-title-md font-semibold">{{ __('Service Customer') }}</h2>
                @if ($services->isEmpty())
                    <p class="mt-3 text-body-md text-on-surface-variant">{{ __('Belum ada service.') }}</p>
                @else
                    <ul class="mt-2 flex flex-col divide-y divide-outline-variant">
                        @foreach ($services as $service)
                            <li class="flex flex-wrap items-center gap-3 py-3">
                                <div class="min-w-0 flex-1">
                                    <p class="font-semibold">@if ($service->queue_number) {{ __('Antrean :nomor', ['nomor' => str_pad($service->queue_number, 3, '0', STR_PAD_LEFT)]) }} — @endif{{ $service->product->name }}</p>
                                    <p class="text-body-sm text-on-surface-variant">{{ $service->received_at ? __('diterima :waktu', ['waktu' => $service->received_at->format('d M Y H:i')]) : __('belum diterima di toko') }}</p>
                                </div>
                                <span class="badge {{ match ($service->status->value) { 'progress' => 'badge-progress', 'on_hold' => 'badge-onhold', 'done' => 'badge-done', 'picked' => 'badge-picked', default => 'badge-waiting' } }}"><span class="dot"></span>{{ $service->status->label() }}</span>
                                <a href="{{ route('admin.services.show', $service) }}" wire:navigate class="btn btn-dark btn-detail btn-sm">{{ __('Detail →') }}</a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </section>
        </div>
    </div>
</div>
