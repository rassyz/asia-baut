<div>
    <x-flash-toast />

    <div class="flex flex-wrap items-center gap-3">
        <div class="min-w-52">
            <h1 class="text-headline-lg font-bold">{{ __('Staf') }}</h1>
            <p class="mt-0.5 text-body-md text-on-surface-variant">{{ __('Kelola akun Admin dan Teknisi yang dapat masuk ke aplikasi.') }}</p>
        </div>
        <a href="{{ route('admin.staf.create') }}" wire:navigate class="btn btn-primary ml-auto py-2.5!"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>{{ __('Tambah Staf') }}</a>
    </div>

    <div class="mt-5 flex flex-wrap gap-2">
        <span class="rounded-full bg-surface-elevated px-3 py-1 text-label-md text-on-surface-variant">{{ __(':count akun', ['count' => $totalStaff]) }}</span>
        <span class="rounded-full bg-surface-elevated px-3 py-1 text-label-md text-on-surface-variant">{{ __(':count Admin', ['count' => $totalAdmin]) }}</span>
        <span class="rounded-full bg-surface-elevated px-3 py-1 text-label-md text-on-surface-variant">{{ __(':count Teknisi', ['count' => $totalTeknisi]) }}</span>
        <span class="rounded-full bg-surface-elevated px-3 py-1 text-label-md text-on-surface-variant">{{ __(':count Nonaktif', ['count' => $totalNonaktif]) }}</span>
    </div>

    <section class="card mt-4 p-6" aria-label="{{ __('Daftar staf') }}">
        <div class="flex flex-wrap items-center gap-3">
            <h2 class="text-title-md font-semibold">{{ __('Daftar Staf') }}</h2>
            <span class="rounded-full bg-surface-elevated px-3 py-1 text-label-md text-on-surface-variant">{{ __(':count akun', ['count' => $users->total()]) }}</span>
            <div class="flex w-full flex-col gap-3 sm:ml-auto sm:w-auto sm:flex-row sm:items-center">
                <div class="relative w-full sm:w-80">
                    <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">search</span>
                    <label class="sr-only" for="cari-staf">{{ __('Cari staf') }}</label>
                    <input id="cari-staf" type="search" wire:model.live.debounce.300ms="search" placeholder="{{ __('Cari nama atau email...') }}" class="input input-l py-2.5!">
                </div>
                <div class="relative w-full shrink-0 sm:w-56">
                    <label class="sr-only" for="filter-role">{{ __('Filter role') }}</label>
                    <select id="filter-role" wire:model.live="roleFilter" class="input appearance-none py-2.5! pr-11">
                        <option value="">{{ __('Semua Role') }}</option>
                        <option value="admin">{{ __('Admin') }}</option>
                        <option value="teknisi">{{ __('Teknisi') }}</option>
                    </select>
                    <span class="material-symbols-outlined pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">expand_more</span>
                </div>
            </div>
        </div>

        @if ($users->isEmpty())
            <div class="py-12 text-center">
                <span class="material-symbols-outlined text-[40px] text-on-surface-variant" aria-hidden="true">manage_accounts</span>
                <p class="mt-3 font-semibold">{{ __('Tidak ada staf') }}</p>
                <p class="mx-auto mt-1 max-w-sm text-body-sm text-on-surface-variant">{{ __('Belum ada akun staf yang cocok dengan pencarian atau filter.') }}</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="tbl mt-2 min-w-220 [&_td]:whitespace-nowrap">
                    <caption class="sr-only">{{ __('Daftar akun staf') }}</caption>
                    <thead>
                        <tr>
                            <th scope="col">{{ __('Staf') }}</th>
                            <th scope="col">{{ __('Role') }}</th>
                            <th scope="col">{{ __('Status') }}</th>
                            <th scope="col">{{ __('Terdaftar') }}</th>
                            <th scope="col" class="th-r">{{ __('Aksi') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $staff)
                            <tr>
                                <td data-label="{{ __('Staf') }}">
                                    <span class="font-semibold">{{ $staff->name }}</span>
                                    <span class="block text-body-sm font-normal text-on-surface-variant">{{ $staff->email }}</span>
                                </td>
                                <td data-label="{{ __('Role') }}"><span class="badge {{ $staff->isAdmin() ? 'badge-progress' : 'badge-waiting' }}"><span class="dot"></span>{{ $staff->role->label() }}</span></td>
                                <td data-label="{{ __('Status') }}"><span class="badge {{ $staff->is_active ? 'badge-aktif' : 'badge-habis-o' }}"><span class="dot"></span>{{ $staff->is_active ? __('Aktif') : __('Nonaktif') }}</span></td>
                                <td data-label="{{ __('Terdaftar') }}"><span class="text-on-surface-variant">{{ $staff->created_at->format('d M Y') }}</span></td>
                                <td data-label="{{ __('Aksi') }}" class="td-r">
                                    <div class="flex flex-wrap justify-end gap-2">
                                        <a href="{{ route('admin.staf.edit', $staff) }}" wire:navigate class="btn btn-dark btn-sm">{{ __('Ubah') }}</a>
                                        @if ($staff->is_active)
                                            <x-confirm-action action="toggleActive" :args="[$staff->id]" title="{{ __('Nonaktifkan Akun?') }}" message="{{ __('Nonaktifkan akun :nama? Akun ini tidak dapat login lagi, tetapi data dan riwayatnya tetap tersimpan.', ['nama' => $staff->name]) }}" confirm-label="{{ __('Nonaktifkan') }}" icon="block" class="btn btn-dark btn-sm"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">block</span>{{ __('Nonaktifkan') }}</x-confirm-action>
                                        @else
                                            <button type="button" wire:click="toggleActive({{ $staff->id }})" class="btn btn-dark btn-sm"><span class="material-symbols-outlined text-[16px]" aria-hidden="true">check_circle</span>{{ __('Aktifkan') }}</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $users->links('pagination.asia-baut') }}</div>
        @endif
    </section>
</div>
