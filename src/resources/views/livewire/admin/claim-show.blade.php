<div class="flex w-full flex-1 flex-col gap-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <flux:heading size="xl">{{ __('Klaim #:id', ['id' => $claim->id]) }}</flux:heading>
        <flux:button :href="route('admin.claims.index')" wire:navigate>{{ __('Kembali ke Daftar') }}</flux:button>
    </div>

    @if (session('status'))
        <p class="rounded-md bg-green-50 px-3 py-2 text-sm font-medium text-green-800 dark:bg-green-950 dark:text-green-300">{{ session('status') }}</p>
    @endif

    <div class="grid gap-4 lg:grid-cols-2">
        <div class="flex flex-col gap-4">
            <x-card title="Customer & Keluhan">
                <dl class="flex flex-col gap-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Nama') }}</dt>
                        <dd class="font-medium">{{ $claim->customer->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-500 dark:text-zinc-400">{{ __('HP / WhatsApp') }}</dt>
                        <dd class="font-medium">{{ $claim->customer->phone }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Email') }}</dt>
                        <dd class="font-medium">{{ $claim->customer->email ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Alamat') }}</dt>
                        <dd class="text-right font-medium">{{ $claim->customer->address ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-500 dark:text-zinc-400">{{ __('No. pesanan') }}</dt>
                        <dd class="font-medium">{{ $claim->order_id ?? '-' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Diajukan') }}</dt>
                        <dd class="font-medium tabular-nums">{{ $claim->created_at->format('d M Y H:i') }}</dd>
                    </div>
                </dl>

                <div class="mt-5">
                    <p class="text-sm font-semibold">{{ __('Keluhan') }}</p>
                    <p class="mt-1 text-sm whitespace-pre-line text-zinc-700 dark:text-zinc-300">{{ $claim->issue_description }}</p>
                </div>
            </x-card>

            <x-card title="Produk">
                <dl class="flex flex-col gap-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Nama') }}</dt>
                        <dd class="font-medium">{{ $claim->product->name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Kode') }}</dt>
                        <dd class="font-mono text-[13px] font-medium">{{ $claim->product->code }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Garansi berakhir') }}</dt>
                        <dd class="font-medium tabular-nums">{{ $claim->product->warrantyEndsAt()->format('d M Y') }}</dd>
                    </div>
                </dl>
                <div class="mt-4">
                    <flux:button size="sm" :href="route('admin.products.show', $claim->product)" wire:navigate>{{ __('Buka Detail Produk') }}</flux:button>
                </div>
            </x-card>
        </div>

        <div class="flex flex-col gap-4">
            <x-card title="Bukti dari Customer">
                <p class="text-sm font-semibold">{{ __('Bukti pembelian') }}</p>
                @if (\Illuminate\Support\Facades\Storage::disk('public')->exists($claim->purchase_proof_path) && str_starts_with(\Illuminate\Support\Facades\Storage::disk('public')->mimeType($claim->purchase_proof_path) ?: '', 'image/'))
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($claim->purchase_proof_path) }}" alt="{{ __('Bukti pembelian') }}" class="mt-2 max-h-80 rounded-md ring-1 ring-zinc-200" />
                @endif
                <div class="mt-2">
                    <a href="{{ \Illuminate\Support\Facades\Storage::url($claim->purchase_proof_path) }}" target="_blank" class="text-sm font-medium text-brand hover:text-brand-hover">{{ __('Buka bukti ukuran penuh') }}</a>
                </div>

                @if ($claim->unboxing_video_path)
                    <p class="mt-5 text-sm font-semibold">{{ __('Video unboxing') }}</p>
                    <video controls class="mt-2 w-full rounded-md ring-1 ring-zinc-200" src="{{ \Illuminate\Support\Facades\Storage::url($claim->unboxing_video_path) }}"></video>
                @endif
            </x-card>

            <x-card title="Validasi">
                <div class="flex items-center gap-3">
                    <span class="text-sm text-zinc-500 dark:text-zinc-400">{{ __('Status klaim') }}</span>
                    <x-status-badge :status="$claim->status" />
                </div>

                @if ($claim->status->value === 'menunggu')
                    <div class="mt-5 flex flex-col gap-4">
                        <flux:button variant="primary" wire:click="approve" wire:confirm="{{ __('Setujui klaim ini? Data service akan dibuat untuk produk ini.') }}" class="w-full">
                            {{ __('Setujui — Buat Data Service') }}
                        </flux:button>

                        <div class="border-t border-zinc-200 pt-4 dark:border-zinc-700">
                            <flux:textarea wire:model="rejection_reason" :label="__('Alasan penolakan')" rows="2" :placeholder="__('Wajib diisi bila klaim ditolak, agar customer paham.')" />
                            <flux:button variant="danger" wire:click="reject" class="mt-3 w-full">{{ __('Tolak Klaim') }}</flux:button>
                        </div>
                    </div>
                @else
                    <dl class="mt-4 flex flex-col gap-3 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Divalidasi oleh') }}</dt>
                            <dd class="font-medium">{{ $claim->validator?->name ?? '-' }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Waktu validasi') }}</dt>
                            <dd class="font-medium tabular-nums">{{ $claim->validated_at?->format('d M Y H:i') }}</dd>
                        </div>
                        @if ($claim->rejection_reason)
                            <div class="flex justify-between gap-4">
                                <dt class="text-zinc-500 dark:text-zinc-400">{{ __('Alasan penolakan') }}</dt>
                                <dd class="text-right font-medium">{{ $claim->rejection_reason }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if ($claim->service)
                        <p class="mt-4 rounded-md bg-blue-50 px-3 py-2 text-sm font-medium text-blue-800 dark:bg-blue-950 dark:text-blue-300">
                            {{ __('Data service #:id sudah dibuat. Langkah berikutnya: konfirmasi penerimaan barang untuk memasukkan ke antrean (Fase 3.5).', ['id' => $claim->service->id]) }}
                        </p>
                    @endif
                @endif
            </x-card>
        </div>
    </div>
</div>
