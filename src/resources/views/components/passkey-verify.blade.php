@props([
    'optionsRoute' => 'passkey.login-options',
    'submitRoute' => 'passkey.login',
    'label' => __('Masuk dengan passkey'),
    'loadingLabel' => __('Memverifikasi...'),
    'separator' => __('Atau lanjutkan dengan email'),
])

@assets
@vite('resources/js/passkeys.js')
@endassets

<div
    x-data="{
        supported: false,
        loading: false,
        error: null,
        updateSupport() {
            this.supported = Boolean(window.Passkeys?.isSupported());
        },
        init() {
            this.updateSupport();

            window.addEventListener('passkeys:ready', () => this.updateSupport(), { once: true });
        },
        async verify() {
            this.loading = true;
            this.error = null;

            try {
                const response = await window.Passkeys.verify({
                    routes: {
                        options: '{{ route($optionsRoute) }}',
                        submit: '{{ route($submitRoute) }}',
                    },
                });

                Livewire.navigate(response.redirect || '/dashboard');
            } catch (e) {
                if (e.constructor?.name !== 'UserCancelledError') {
                    this.error = e.message;
                }
            } finally {
                this.loading = false;
            }
        },
    }"
>
    <template x-if="supported">
        <div>
            <div class="grid gap-2">
                <button
                    type="button"
                    class="btn btn-dark w-full py-3!"
                    x-on:click="verify()"
                    x-bind:disabled="loading"
                >
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">fingerprint</span>
                    <span x-show="!loading">{{ $label }}</span>
                    <span x-show="loading" x-cloak>{{ $loadingLabel }}</span>
                </button>

                <p x-show="error" x-text="error" x-cloak
                   class="text-center text-body-sm font-medium text-error"></p>
            </div>

            <div class="relative my-6">
                <div class="absolute inset-0 flex items-center">
                    <div class="w-full border-t border-outline-variant"></div>
                </div>

                <div class="relative flex justify-center text-label-md uppercase">
                    <span class="bg-surface-card px-2 text-on-surface-variant">
                        {{ $separator }}
                    </span>
                </div>
            </div>
        </div>
    </template>
</div>
