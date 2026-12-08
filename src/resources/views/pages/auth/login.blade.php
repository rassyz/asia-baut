<x-layouts::auth :title="__('Log in')">
    <main class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <div class="card w-full max-w-120 rounded-3xl! p-10 text-center">
            <a href="{{ route('home') }}" wire:navigate class="group block" aria-label="{{ __('Kembali ke beranda') }}">
                <span class="icon-box mx-auto size-14 rounded-2xl bg-primary transition group-hover:bg-primary-hover"><svg viewBox="0 0 24 24" class="size-7 text-white" fill="currentColor" aria-hidden="true"><path d="M12.7 2.3 21 6.6v10.8l-8.3 4.3-8.3-4.3V6.6L12.7 2.3Zm-.7 4.2a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0 3a2 2 0 1 1 0 4 2 2 0 0 1 0-4Z"/></svg></span>
                <span class="mt-4 block text-[22px] font-bold tracking-wide">{{ __('ASIA BAUT') }}</span>
                <span class="mt-1 block text-body-sm text-on-surface-variant">{{ __('Masuk ke dashboard service perkakas') }}</span>
            </a>
            <span class="mt-5 inline-flex items-center gap-1.5 rounded-full bg-surface-elevated px-3 py-1.5 text-label-md text-on-surface-variant"><span class="material-symbols-outlined text-[14px] text-amber" aria-hidden="true">verified_user</span>{{ __('Khusus Admin & Teknisi') }}</span>

            <x-auth-session-status class="mt-4 text-center text-body-sm text-success" :status="session('status')" />

            {{-- @chisel-passkeys --}}
            <div class="mt-6">
                <x-passkey-verify />
            </div>
            {{-- @end-chisel-passkeys --}}

            @if ($errors->any())
                <p class="mt-5 flex items-center gap-2 rounded-full border border-error/60 bg-surface px-4 py-2.5 text-left text-body-sm font-medium text-error" role="alert"><span class="material-symbols-outlined shrink-0 text-[18px]" aria-hidden="true">error</span>{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 flex flex-col gap-5 text-left">
                @csrf

                <div>
                    <label for="email" class="text-label-lg font-semibold">{{ __('Email') }}</label>
                    <div class="relative mt-2">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">mail</span>
                        <input id="email" name="email" type="email" inputmode="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="nama@contoh.com" class="input input-l @error('email') input-error @enderror">
                    </div>
                </div>

                <div>
                    <label for="password" class="text-label-lg font-semibold">{{ __('Kata Sandi') }}</label>
                    <div class="relative mt-2">
                        <span class="material-symbols-outlined absolute left-4 top-1/2 -translate-y-1/2 text-[20px] text-on-surface-variant" aria-hidden="true">lock</span>
                        <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="{{ __('Masukkan kata sandi') }}" class="input input-l input-r @error('password') input-error @enderror">
                        <button type="button" id="toggle-password" aria-label="{{ __('Tampilkan kata sandi') }}" class="absolute right-3 top-1/2 flex size-9 -translate-y-1/2 items-center justify-center rounded-full text-on-surface-variant transition hover:text-on-surface">
                            <span class="material-symbols-outlined text-[20px]" id="toggle-password-icon" aria-hidden="true">visibility</span>
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <label class="flex cursor-pointer items-center gap-2 text-body-sm text-on-surface-variant">
                        <input type="checkbox" name="remember" class="size-4 rounded border-outline-variant bg-surface-elevated accent-[#C2410C]" @checked(old('remember'))> {{ __('Ingat saya') }}
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" wire:navigate class="ml-auto text-body-sm font-semibold text-amber hover:underline">{{ __('Lupa kata sandi?') }}</a>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary w-full py-3! text-[15px]" data-test="login-button">{{ __('Masuk') }}</button>
            </form>
        </div>
    </main>

    <script>
        document.getElementById('toggle-password')?.addEventListener('click', function () {
            var input = document.getElementById('password');
            var icon = document.getElementById('toggle-password-icon');
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            icon.textContent = show ? 'visibility_off' : 'visibility';
            this.setAttribute('aria-label', show ? '{{ __('Sembunyikan kata sandi') }}' : '{{ __('Tampilkan kata sandi') }}');
            input.focus();
        });
    </script>
</x-layouts::auth>
