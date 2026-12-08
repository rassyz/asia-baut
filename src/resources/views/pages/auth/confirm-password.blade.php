<x-layouts::auth :title="__('Confirm password')">
    <main class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <div class="card w-full max-w-105 rounded-[24px]! p-8 text-center">
            <span class="icon-box mx-auto size-13 rounded-2xl bg-primary"><svg viewBox="0 0 24 24" class="size-7 text-white" fill="currentColor" aria-hidden="true"><path d="M12.7 2.3 21 6.6v10.8l-8.3 4.3-8.3-4.3V6.6L12.7 2.3Zm-.7 4.2a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0 3a2 2 0 1 1 0 4 2 2 0 0 1 0-4Z"/></svg></span>
            <h1 class="mt-4 text-[22px] font-bold">{{ __('Konfirmasi Kata Sandi') }}</h1>
            <p class="mt-1 text-body-sm leading-relaxed text-on-surface-variant">{{ __('Ini area aman aplikasi. Konfirmasikan kata sandi Anda sebelum melanjutkan.') }}</p>

            <x-auth-session-status class="mt-4 text-center text-body-sm text-success" :status="session('status')" />

            {{-- @chisel-passkeys --}}
            <x-passkey-verify
                options-route="passkey.confirm-options"
                submit-route="passkey.confirm"
                :label="__('Konfirmasi dengan passkey')"
                :loading-label="__('Memverifikasi...')"
                :separator="__('Atau konfirmasi dengan kata sandi')"
            />
            {{-- @end-chisel-passkeys --}}

            @if ($errors->any())
                <p class="mt-5 flex items-center gap-2 rounded-full border border-error/60 bg-surface px-4 py-2.5 text-left text-body-sm font-medium text-error" role="alert"><span class="material-symbols-outlined shrink-0 text-[18px]" aria-hidden="true">error</span>{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('password.confirm.store') }}" class="mt-5 flex flex-col gap-4 text-left">
                @csrf

                <div>
                    <label for="password" class="text-label-lg font-semibold">{{ __('Kata Sandi') }}</label>
                    <div class="relative mt-2">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">lock</span>
                        <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="{{ __('Kata sandi') }}" class="input input-l @error('password') input-error @enderror">
                    </div>
                    @error('password') <p class="mt-1.5 text-label-md font-medium text-error">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn btn-primary w-full py-3! text-[15px]" data-test="confirm-password-button">{{ __('Konfirmasi') }}</button>
            </form>
        </div>
    </main>
</x-layouts::auth>
