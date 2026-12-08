<x-layouts::auth :title="__('Two-factor authentication')">
    <main class="flex min-h-screen flex-col items-center justify-center px-4 py-10">
        <div class="card w-full max-w-105 rounded-[24px]! p-8 text-center">
            <img src="{{ asset('logo-asiabaut.svg') }}" alt="{{ __('Logo Asia Baut') }}" class="mx-auto size-13">

            <div
                class="relative mt-4 w-full"
                x-cloak
                x-data="{
                    showRecoveryInput: @js($errors->has('recovery_code')),
                    code: '',
                    recovery_code: '',
                    focusOtp() {
                        this.$nextTick(() => this.$refs.otp?.querySelector('input')?.focus());
                    },
                    init() {
                        if (! this.showRecoveryInput) {
                            this.focusOtp();
                        }
                    },
                    toggleInput() {
                        this.showRecoveryInput = !this.showRecoveryInput;

                        this.code = '';
                        this.recovery_code = '';

                        $nextTick(() => {
                            this.showRecoveryInput
                                ? this.$refs.recovery_code?.focus()
                                : this.focusOtp();
                        });
                    },
                }"
            >
                <div x-show="!showRecoveryInput">
                    <h1 class="text-[22px] font-bold">{{ __('Kode Autentikasi') }}</h1>
                    <p class="mt-1 text-body-sm leading-relaxed text-on-surface-variant">{{ __('Masukkan kode autentikasi dari aplikasi authenticator Anda.') }}</p>
                </div>

                <div x-show="showRecoveryInput">
                    <h1 class="text-[22px] font-bold">{{ __('Kode Pemulihan') }}</h1>
                    <p class="mt-1 text-body-sm leading-relaxed text-on-surface-variant">{{ __('Konfirmasikan akses ke akun Anda dengan memasukkan salah satu kode pemulihan darurat Anda.') }}</p>
                </div>

                <form method="POST" action="{{ route('two-factor.login.store') }}">
                    @csrf

                    <div class="space-y-5 text-center">
                        <div x-show="!showRecoveryInput">
                            <div class="my-5 flex items-center justify-center" x-ref="otp">
                                <flux:otp
                                    x-model="code"
                                    length="6"
                                    name="code"
                                    label="OTP Code"
                                    label:sr-only
                                    class="mx-auto"
                                 />
                            </div>
                        </div>

                        <div x-show="showRecoveryInput">
                            <div class="my-5">
                                <input
                                    type="text"
                                    name="recovery_code"
                                    x-ref="recovery_code"
                                    x-bind:required="showRecoveryInput"
                                    autocomplete="one-time-code"
                                    x-model="recovery_code"
                                    class="input text-center @error('recovery_code') input-error @enderror"
                                >
                            </div>

                            @error('recovery_code')
                                <p class="text-body-sm font-medium text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-full py-3! text-[15px]">{{ __('Lanjutkan') }}</button>
                    </div>

                    <div class="mt-5 space-x-0.5 text-center text-sm leading-5">
                        <span class="text-on-surface-variant">{{ __('atau Anda bisa') }}</span>
                        <span class="inline cursor-pointer font-semibold text-primary-bright underline" x-show="!showRecoveryInput" @click="toggleInput()">{{ __('masuk dengan kode pemulihan') }}</span>
                        <span class="inline cursor-pointer font-semibold text-primary-bright underline" x-show="showRecoveryInput" @click="toggleInput()" style="display: none">{{ __('masuk dengan kode autentikasi') }}</span>
                    </div>
                </form>
            </div>
        </div>
    </main>
</x-layouts::auth>
