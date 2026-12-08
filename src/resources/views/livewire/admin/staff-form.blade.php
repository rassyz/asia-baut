<div>
    <div class="mx-auto mt-2 max-w-180">
        <a href="{{ route('admin.staf.index') }}" wire:navigate class="inline-flex items-center gap-1.5 text-label-lg font-semibold text-primary-bright hover:underline"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>{{ __('Kembali ke Staf') }}</a>
        <h1 class="mt-3 text-headline-lg font-bold">{{ $user ? __('Ubah Staf') : __('Tambah Staf') }}</h1>
        <p class="mt-1 text-body-md text-on-surface-variant">{{ $user ? __('Perbarui data akun staf ini.') : __('Buat akun baru untuk Admin atau Teknisi.') }}</p>

        <form wire:submit="save" class="card mt-6 flex flex-col gap-5 p-7">
            <div>
                <label for="f-nama" class="text-label-md text-on-surface-variant">{{ __('Nama lengkap') }}</label>
                <input id="f-nama" type="text" wire:model="name" placeholder="{{ __('cth: Budi Santoso') }}" class="input mt-2 @error('name') input-error @enderror" @error('name') aria-invalid="true" @enderror>
                @error('name') <p class="mt-2 text-label-md font-medium text-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="f-email" class="text-label-md text-on-surface-variant">{{ __('Email') }}</label>
                <input id="f-email" type="email" inputmode="email" wire:model="email" placeholder="{{ __('cth: budi@asiabaut.test') }}" class="input mt-2 @error('email') input-error @enderror" @error('email') aria-invalid="true" @enderror>
                @error('email') <p class="mt-2 text-label-md font-medium text-error">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="f-role" class="text-label-md text-on-surface-variant">{{ __('Role') }}</label>
                <div class="relative mt-2">
                    <select id="f-role" wire:model="role" class="input appearance-none pr-11 @error('role') input-error @enderror" @error('role') aria-invalid="true" @enderror>
                        @foreach ($roles as $roleOption)
                            <option value="{{ $roleOption->value }}">{{ $roleOption->label() }}</option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">expand_more</span>
                </div>
                @error('role') <p class="mt-2 text-label-md font-medium text-error">{{ $message }}</p> @enderror
            </div>
            <div class="grid gap-5 sm:grid-cols-2">
                <div>
                    <label for="f-sandi" class="text-label-md text-on-surface-variant">{{ $user ? __('Kata sandi baru (opsional)') : __('Kata sandi') }}</label>
                    <input id="f-sandi" type="password" wire:model="password" autocomplete="new-password" class="input mt-2 @error('password') input-error @enderror" @error('password') aria-invalid="true" @enderror>
                    @error('password') <p class="mt-2 text-label-md font-medium text-error">{{ $message }}</p> @enderror
                    @if ($user)
                        <p class="mt-2 text-label-md text-on-surface-variant">{{ __('Kosongkan bila kata sandi tidak ingin diubah.') }}</p>
                    @endif
                </div>
                <div>
                    <label for="f-sandi2" class="text-label-md text-on-surface-variant">{{ __('Konfirmasi kata sandi') }}</label>
                    <input id="f-sandi2" type="password" wire:model="password_confirmation" autocomplete="new-password" class="input mt-2">
                </div>
            </div>
            <div class="info-amber">
                <span class="material-symbols-outlined shrink-0 text-[18px] text-amber" aria-hidden="true">info</span>
                <p>{{ $user ? __('Perubahan role berlaku pada login berikutnya. Menonaktifkan akun dilakukan dari daftar staf.') : __('Akun langsung aktif dan email dianggap terverifikasi — staf dapat login segera setelah akun dibuat. Sampaikan kata sandinya secara langsung kepada yang bersangkutan.') }}</p>
            </div>
            <div class="flex justify-end gap-3 border-t border-outline-variant pt-5">
                <a href="{{ route('admin.staf.index') }}" wire:navigate class="btn btn-dark">{{ __('Batal') }}</a>
                <button type="submit" wire:loading.attr="disabled" class="btn btn-primary px-6!"><span wire:loading.remove>{{ $user ? __('Simpan Perubahan') : __('Buat Akun') }}</span><span wire:loading>{{ __('Menyimpan...') }}</span></button>
            </div>
        </form>
    </div>
</div>
