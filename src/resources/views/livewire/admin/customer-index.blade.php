<div>
    <div class="flex flex-wrap items-center gap-3">
        <div class="min-w-52">
            <h1 class="text-headline-lg font-bold">{{ __('Customer') }}</h1>
            <p class="mt-0.5 text-body-md text-on-surface-variant">{{ __('Data customer yang pernah mengajukan klaim garansi.') }}</p>
        </div>
    </div>

    <section class="card mt-6 p-6" aria-label="{{ __('Daftar customer') }}">
        <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
            <div class="flex items-center gap-3">
                <h2 class="text-title-md font-semibold">{{ __('Daftar Customer') }}</h2>
                <span class="rounded-full bg-surface-elevated px-3 py-1 text-label-md text-on-surface-variant">{{ __(':count customer', ['count' => $totalCustomers]) }}</span>
            </div>
            <div class="relative w-full sm:ml-auto sm:max-w-xs">
                <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">search</span>
                <label class="sr-only" for="cari-customer">{{ __('Cari customer') }}</label>
                <input id="cari-customer" type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('Cari nama, HP, atau email...') }}" class="input input-l py-2.5!">
            </div>
        </div>

        @if ($customers->isEmpty())
            <div class="py-12 text-center">
                <span class="material-symbols-outlined text-[40px] text-on-surface-variant" aria-hidden="true">group</span>
                <p class="mt-3 font-semibold">{{ __('Tidak ada customer') }}</p>
                <p class="mx-auto mt-1 max-w-sm text-body-sm text-on-surface-variant">{{ __('Belum ada customer yang cocok. Customer terdaftar otomatis saat mengajukan klaim garansi.') }}</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="tbl mt-2 min-w-220 [&_td]:whitespace-nowrap">
                    <caption class="sr-only">{{ __('Daftar customer terdaftar') }}</caption>
                    <thead>
                        <tr>
                            <th scope="col">{{ __('Customer') }}</th>
                            <th scope="col">{{ __('No. HP') }}</th>
                            <th scope="col">{{ __('Klaim') }}</th>
                            <th scope="col">{{ __('Service') }}</th>
                            <th scope="col">{{ __('Terdaftar') }}</th>
                            <th scope="col" class="th-r">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customers as $customer)
                            <tr>
                                <td data-label="{{ __('Customer') }}">
                                    <span class="font-semibold">{{ $customer->name }}</span>
                                    @if ($customer->email)
                                        <span class="block text-body-sm font-normal text-on-surface-variant">{{ $customer->email }}</span>
                                    @endif
                                </td>
                                <td data-label="{{ __('No. HP') }}"><span class="tnum">{{ $customer->phone }}</span></td>
                                <td data-label="{{ __('Klaim') }}"><span class="tnum">{{ $customer->claims_count }}</span></td>
                                <td data-label="{{ __('Service') }}"><span class="tnum">{{ $customer->services_count }}</span></td>
                                <td data-label="{{ __('Terdaftar') }}"><span class="text-on-surface-variant">{{ $customer->created_at->format('d M Y') }}</span></td>
                                <td data-label="{{ __('Aksi') }}" class="td-r"><a href="{{ route('admin.customers.show', $customer) }}" wire:navigate class="btn btn-dark btn-detail btn-sm">{{ __('Detail →') }}</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($customers->hasPages())
                <div class="mt-4">{{ $customers->links('pagination.asia-baut') }}</div>
            @endif
        @endif
    </section>
</div>
