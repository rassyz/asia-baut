<div class="relative mx-auto max-w-md" x-data="{ terbuka: false }" @click.outside="terbuka = false" @keydown.escape="terbuka = false">
    <label class="sr-only" for="cari-global">{{ __('Cari') }}</label>
    <span class="material-symbols-outlined pointer-events-none absolute left-4 top-5.5 z-10 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">search</span>
    <input id="cari-global" type="search" autocomplete="off" placeholder="{{ __('Cari produk, klaim, atau nomor antrean') }}"
        wire:model.live.debounce.300ms="query" @focus="terbuka = true" @input="terbuka = true"
        class="h-11 w-full rounded-full border border-outline-variant bg-surface-elevated pl-11 pr-12 text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary-bright focus:outline-none">
    <kbd class="pointer-events-none absolute right-4 top-5.5 -translate-y-1/2 rounded-md bg-surface-card px-1.5 py-0.5 text-[11px] text-on-surface-variant" aria-hidden="true">/</kbd>

    @if ($aktif)
        <div x-show="terbuka" x-cloak class="absolute inset-x-0 top-full z-50 mt-2 overflow-hidden rounded-2xl border border-outline-variant bg-surface-card shadow-xl shadow-black/40">
            <div wire:loading wire:target="query" class="px-4 py-3 text-body-sm text-on-surface-variant">{{ __('Mencari…') }}</div>

            <div wire:loading.remove wire:target="query">
                @if ($products->isEmpty() && $customers->isEmpty() && $claims->isEmpty() && $services->isEmpty())
                    <p class="px-4 py-3 text-body-sm text-on-surface-variant">{{ __('Tidak ada hasil untuk ":q".', ['q' => trim($query)]) }}</p>
                @endif

                @if ($products->isNotEmpty())
                    <p class="px-4 pb-1 pt-3 text-label-md font-semibold uppercase tracking-wide text-on-surface-variant">{{ __('Produk') }}</p>
                    @foreach ($products as $product)
                        <a href="{{ route('admin.products.show', $product) }}" wire:navigate class="flex items-center gap-3 px-4 py-2 hover:bg-surface-elevated">
                            <span class="material-symbols-outlined text-[20px] text-on-surface-variant" aria-hidden="true">inventory_2</span>
                            <span class="min-w-0">
                                <span class="block truncate font-semibold">{{ $product->name }}</span>
                                <span class="block text-body-sm text-on-surface-variant">{{ $product->code }} @if ($product->brand) · {{ $product->brand }} @endif</span>
                            </span>
                        </a>
                    @endforeach
                @endif

                @if ($customers->isNotEmpty())
                    <p class="px-4 pb-1 pt-3 text-label-md font-semibold uppercase tracking-wide text-on-surface-variant">{{ __('Customer') }}</p>
                    @foreach ($customers as $customer)
                        <a href="{{ route('admin.customers.show', $customer) }}" wire:navigate class="flex items-center gap-3 px-4 py-2 hover:bg-surface-elevated">
                            <span class="material-symbols-outlined text-[20px] text-on-surface-variant" aria-hidden="true">person</span>
                            <span class="min-w-0">
                                <span class="block truncate font-semibold">{{ $customer->name }}</span>
                                <span class="block text-body-sm text-on-surface-variant">{{ $customer->phone }}</span>
                            </span>
                        </a>
                    @endforeach
                @endif

                @if ($claims->isNotEmpty())
                    <p class="px-4 pb-1 pt-3 text-label-md font-semibold uppercase tracking-wide text-on-surface-variant">{{ __('Klaim') }}</p>
                    @foreach ($claims as $claim)
                        <a href="{{ route('admin.claims.show', $claim) }}" wire:navigate class="flex items-center gap-3 px-4 py-2 hover:bg-surface-elevated">
                            <span class="material-symbols-outlined text-[20px] text-on-surface-variant" aria-hidden="true">assignment</span>
                            <span class="min-w-0">
                                <span class="block truncate font-semibold">{{ 'KLM-'.str_pad($claim->id, 3, '0', STR_PAD_LEFT) }} — {{ $claim->product->name }}</span>
                                <span class="block text-body-sm text-on-surface-variant">{{ $claim->customer->name }} · {{ $claim->status->label() }}</span>
                            </span>
                        </a>
                    @endforeach
                @endif

                @if ($services->isNotEmpty())
                    <p class="px-4 pb-1 pt-3 text-label-md font-semibold uppercase tracking-wide text-on-surface-variant">{{ __('Antrean & Riwayat') }}</p>
                    @foreach ($services as $service)
                        <a href="{{ $isAdmin ? route('admin.services.show', $service) : route('teknisi.work', $service) }}" wire:navigate class="flex items-center gap-3 px-4 py-2 hover:bg-surface-elevated">
                            <span class="material-symbols-outlined text-[20px] text-on-surface-variant" aria-hidden="true">build</span>
                            <span class="min-w-0">
                                <span class="block truncate font-semibold">@if ($service->queue_number) {{ __('Antrean :nomor', ['nomor' => str_pad($service->queue_number, 3, '0', STR_PAD_LEFT)]) }} — @endif{{ $service->product->name }}</span>
                                <span class="block text-body-sm text-on-surface-variant">{{ $service->customer->name }} · {{ $service->status->label() }}</span>
                            </span>
                        </a>
                    @endforeach
                @endif
                <div class="pb-2"></div>
            </div>
        </div>
    @endif
</div>
