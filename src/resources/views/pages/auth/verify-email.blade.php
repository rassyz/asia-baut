<x-layouts::auth :title="__('Email verification')">
    <main class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <div class="card w-full max-w-105 rounded-[24px]! p-8 text-center">
            <span class="icon-box mx-auto size-13 rounded-2xl bg-primary"><svg viewBox="0 0 24 24" class="size-7 text-white" fill="currentColor" aria-hidden="true"><path d="M12.7 2.3 21 6.6v10.8l-8.3 4.3-8.3-4.3V6.6L12.7 2.3Zm-.7 4.2a5 5 0 1 0 0 10 5 5 0 0 0 0-10Zm0 3a2 2 0 1 1 0 4 2 2 0 0 1 0-4Z"/></svg></span>
            <h1 class="mt-4 text-[22px] font-bold">{{ __('Verifikasi Email') }}</h1>
            <p class="mt-1 text-body-sm leading-relaxed text-on-surface-variant">{{ __('Verifikasi alamat email Anda dengan mengeklik tautan yang baru saja kami kirimkan ke email Anda.') }}</p>

            @if (session('status') == 'verification-link-sent')
                <p class="mt-5 flex items-center gap-2 rounded-2xl border border-success/40 bg-success-container px-4 py-3 text-left text-body-sm font-medium text-success" role="status"><span class="material-symbols-outlined shrink-0 text-[18px]" aria-hidden="true">check_circle</span>{{ __('Tautan verifikasi baru telah dikirim ke alamat email yang Anda berikan saat pendaftaran.') }}</p>
            @endif

            <div class="mt-6 flex flex-col items-center gap-3">
                <form method="POST" action="{{ route('verification.send') }}" class="w-full">
                    @csrf
                    <button type="submit" class="btn btn-primary w-full py-3! text-[15px]">{{ __('Kirim Ulang Email Verifikasi') }}</button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-body-sm font-semibold text-on-surface-variant hover:text-on-surface hover:underline" data-test="logout-button">{{ __('Keluar') }}</button>
                </form>
            </div>
        </div>
    </main>
</x-layouts::auth>
