<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark" data-theme="dark">
    <head>
        <script>try{var t=localStorage.getItem('asiabaut-theme');var d=(t==='light'||t==='dark')?t:(t==='system'?(window.matchMedia('(prefers-color-scheme: light)').matches?'light':'dark'):'dark');document.documentElement.dataset.theme=d;document.documentElement.classList.toggle('dark',d==='dark');}catch(e){}</script>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-surface font-sans text-on-surface antialiased">
        @php
            /** @var \App\Models\User $user */
            $user = auth()->user();
            $isAdmin = $user->isAdmin();
            $roleLabel = $user->role?->label() ?? \App\Enums\UserRole::Teknisi->label();
            $initials = $user->initials();

            $navItems = [
                ['key' => 'dashboard', 'icon' => 'dashboard', 'label' => __('Dashboard'), 'href' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
            ];
            if ($isAdmin) {
                $navItems[] = ['key' => 'products', 'icon' => 'inventory_2', 'label' => __('Produk'), 'href' => route('admin.products.index'), 'active' => request()->routeIs('admin.products.*')];
                $navItems[] = ['key' => 'claims', 'icon' => 'verified_user', 'label' => __('Klaim'), 'href' => route('admin.claims.index'), 'active' => request()->routeIs('admin.claims.*')];
                $navItems[] = ['key' => 'customers', 'icon' => 'group', 'label' => __('Customer'), 'href' => route('admin.customers.index'), 'active' => request()->routeIs('admin.customers.*')];
                $navItems[] = ['key' => 'staf', 'icon' => 'manage_accounts', 'label' => __('Staf'), 'href' => route('admin.staf.index'), 'active' => request()->routeIs('admin.staf.*')];
                $navItems[] = ['key' => 'services', 'icon' => 'format_list_numbered', 'label' => __('Antrean'), 'href' => route('admin.services.index'), 'active' => request()->routeIs('admin.services.*')];
                $navItems[] = ['key' => 'history', 'icon' => 'history', 'label' => __('Riwayat'), 'href' => route('admin.history'), 'active' => request()->routeIs('admin.history')];
            } else {
                $navItems[] = ['key' => 'queue', 'icon' => 'format_list_numbered', 'label' => __('Antrean Saya'), 'href' => route('teknisi.queue'), 'active' => request()->routeIs('teknisi.*')];
            }

            // Bottom bar mobile: maksimal 4 slot. Admin menampilkan 3 menu utama
            // (Dashboard, Klaim, Antrean) + tombol Menu berisi sisanya.
            if ($isAdmin) {
                $primaryKeys = ['dashboard', 'claims', 'services'];
                $byKey = collect($navItems)->keyBy('key');
                $bottomPrimary = collect($primaryKeys)->map(fn ($k) => $byKey->get($k))->filter()->values()->all();
                $bottomRest = collect($navItems)->reject(fn ($i) => in_array($i['key'], $primaryKeys, true))->values()->all();
            } else {
                $bottomPrimary = $navItems;
                $bottomRest = [];
            }
            $restActive = collect($bottomRest)->contains('active', true);

            $nextQueue = null;
            if (! $isAdmin) {
                $nextQueue = \App\Models\Service::query()
                    ->where('status', 'waiting')
                    ->whereNotNull('received_at')
                    ->orderBy('received_at')
                    ->first();
            }

            $isDashboard = request()->routeIs('dashboard');
            $crumbs = null;
            if (! $isDashboard) {
                $crumbs = [[$roleLabel, route('dashboard')]];
                $seg = null;
                $sub = null;
                if (request()->routeIs('admin.products.*')) {
                    $seg = [__('Produk & QR Code'), route('admin.products.index')];
                    $sub = match (true) {
                        request()->routeIs('admin.products.create') => __('Tambah Produk'),
                        request()->routeIs('admin.products.edit') => __('Edit Produk'),
                        request()->routeIs('admin.products.show') => __('Detail Produk'),
                        default => null,
                    };
                } elseif (request()->routeIs('admin.claims.*')) {
                    $seg = [__('Klaim'), route('admin.claims.index')];
                    $sub = request()->routeIs('admin.claims.show') ? __('Detail Klaim') : null;
                } elseif (request()->routeIs('admin.customers.*')) {
                    $seg = [__('Customer'), route('admin.customers.index')];
                    $sub = request()->routeIs('admin.customers.show') ? __('Detail Customer') : null;
                } elseif (request()->routeIs('admin.staf.*')) {
                    $seg = [__('Staf'), route('admin.staf.index')];
                    $sub = match (true) {
                        request()->routeIs('admin.staf.create') => __('Tambah Staf'),
                        request()->routeIs('admin.staf.edit') => __('Ubah Staf'),
                        default => null,
                    };
                } elseif (request()->routeIs('admin.services.*')) {
                    $seg = [__('Antrean Service FCFS'), route('admin.services.index')];
                    $sub = request()->routeIs('admin.services.show') ? __('Detail Service') : null;
                } elseif (request()->routeIs('admin.history')) {
                    $seg = [__('Riwayat'), route('admin.history')];
                } elseif (request()->routeIs('teknisi.*')) {
                    $seg = [__('Antrean Saya'), route('teknisi.queue')];
                    $sub = request()->routeIs('teknisi.work') ? __('Pekerjaan Service') : null;
                } elseif (request()->routeIs('profile.*') || request()->routeIs('password.*') || request()->routeIs('appearance.*')) {
                    $seg = [__('Pengaturan'), route('profile.edit')];
                }
                if ($seg) {
                    $crumbs[] = $seg;
                }
                if ($sub) {
                    $crumbs[] = [$sub, null];
                }
            }
        @endphp

        <div class="flex min-h-screen">
            {{-- ===== Sidebar desktop ===== --}}
            <aside class="sidebar sticky top-0 hidden h-screen flex-col border-r border-outline-variant bg-surface-sidebar p-4 md:flex">
                <a href="{{ route('dashboard') }}" wire:navigate class="flex items-center gap-3 px-2 pt-2">
                    <img src="{{ asset('logo-asiabaut.svg') }}" alt="{{ __('Logo Asia Baut') }}" class="size-10">
                    <span>
                        <span class="block text-[15px] font-bold tracking-wide">ASIA BAUT</span>
                        <span class="block text-[11px] text-on-surface-variant">{{ __('Service Perkakas') }}</span>
                    </span>
                </a>

                <nav class="mt-8 flex flex-col gap-1.5" aria-label="{{ __('Navigasi utama') }}">
                    @foreach ($navItems as $item)
                        <a href="{{ $item['href'] }}" wire:navigate class="nav-link{{ $item['active'] ? ' nav-active' : '' }}" @if ($item['active']) aria-current="page" @endif>
                            <span class="material-symbols-outlined{{ $item['active'] ? ' fill' : '' }} text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                            <span>{{ $item['label'] }}</span>
                            @if ($item['key'] === 'claims')
                                <livewire:pending-claim-badge variant="pill" />
                            @endif
                        </a>
                    @endforeach
                </nav>

                <div class="mt-auto flex flex-col gap-3">
                    @if (! $isAdmin && $nextQueue)
                        <div class="card-promo p-4">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[20px] text-amber" aria-hidden="true">confirmation_number</span>
                                <h3 class="text-title-sm font-semibold">{{ __('Giliran Berikutnya') }}</h3>
                            </div>
                            <div class="mt-3 flex items-center justify-between rounded-full bg-surface px-4 py-2">
                                <span class="text-label-md text-on-surface-variant">{{ __('Nomor Antrean') }}</span>
                                <span class="tnum text-lg font-bold text-amber">{{ str_pad($nextQueue->queue_number, 3, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <a href="{{ route('teknisi.queue') }}" wire:navigate class="btn btn-primary mt-3 w-full py-2.5! text-[13px]">{{ __('Ambil Pekerjaan') }}</a>
                        </div>
                    @endif

                    <details class="group relative">
                        <summary class="flex w-full cursor-pointer list-none items-center gap-2.5 rounded-full border border-outline-variant bg-surface-elevated py-1.5 pl-1.5 pr-3 [&::-webkit-details-marker]:hidden">
                            <span class="icon-box size-8 shrink-0 rounded-full bg-primary text-label-md font-bold text-white">{{ $initials }}</span>
                            <span class="min-w-0 flex-1 text-left">
                                <span class="block truncate text-[13px] font-semibold leading-tight">{{ $user->name }}</span>
                                <span class="block text-[11px] leading-tight text-on-surface-variant">{{ $roleLabel }}</span>
                            </span>
                            <span class="material-symbols-outlined shrink-0 text-[18px] text-on-surface-variant" aria-hidden="true">expand_less</span>
                        </summary>
                        <div class="absolute bottom-full left-0 right-0 z-50 mb-2 rounded-2xl border border-outline-variant bg-surface-card p-2 shadow-xl shadow-black/40">
                            <div class="flex items-center gap-3 p-2">
                                <span class="icon-box size-10 shrink-0 rounded-full bg-primary text-label-lg font-bold text-white">{{ $initials }}</span>
                                <span class="min-w-0">
                                    <span class="block truncate text-title-sm font-semibold">{{ $user->name }}</span>
                                    <span class="block truncate text-label-md text-on-surface-variant">{{ $user->email }}</span>
                                </span>
                            </div>
                            <div class="my-1 border-t border-outline-variant"></div>
                            <a href="{{ route('profile.edit') }}" wire:navigate class="flex items-center gap-3 rounded-xl px-3 py-2 text-body-md hover:bg-surface-elevated">
                                <span class="material-symbols-outlined text-[20px] text-on-surface-variant" aria-hidden="true">settings</span>{{ __('Pengaturan') }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2 text-left text-body-md hover:bg-surface-elevated" data-test="logout-button">
                                    <span class="material-symbols-outlined text-[20px] text-on-surface-variant" aria-hidden="true">logout</span>{{ __('Keluar') }}
                                </button>
                            </form>
                        </div>
                    </details>
                </div>
            </aside>

            <div class="min-w-0 flex-1">
                {{-- ===== Header mobile ===== --}}
                <div class="mobile-topbar sticky top-0 z-40 flex-col gap-3 border-b border-outline-variant bg-surface-sidebar px-4 py-3">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('logo-asiabaut.svg') }}" alt="{{ __('Logo Asia Baut') }}" class="size-9">
                        <span class="text-[15px] font-bold tracking-wide">ASIA BAUT</span>
                        <button type="button" aria-label="{{ __('Appearance — mode terang/gelap') }}" title="{{ __('Appearance — mode terang/gelap') }}" class="theme-toggle ml-auto flex size-10 items-center justify-center rounded-full border border-outline-variant bg-surface-elevated">
                            <span class="icon-sun"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">light_mode</span></span>
                            <span class="icon-moon"><span class="material-symbols-outlined text-[20px]" aria-hidden="true">dark_mode</span></span>
                        </button>
                        <details class="group relative">
                            <summary class="flex cursor-pointer list-none [&::-webkit-details-marker]:hidden" aria-label="{{ __('Menu profil :nama', ['nama' => $user->name]) }}">
                                <span class="icon-box size-9 rounded-full bg-primary text-[12px] font-bold text-white">{{ $initials }}</span>
                            </summary>
                            <div class="absolute right-0 z-50 mt-2 w-60 rounded-2xl border border-outline-variant bg-surface-card p-2 shadow-xl shadow-black/40">
                                <div class="flex items-center gap-3 p-2">
                                    <span class="icon-box size-10 shrink-0 rounded-full bg-primary text-label-lg font-bold text-white">{{ $initials }}</span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-title-sm font-semibold">{{ $user->name }}</span>
                                        <span class="block truncate text-label-md text-on-surface-variant">{{ $user->email }}</span>
                                    </span>
                                </div>
                                <div class="my-1 border-t border-outline-variant"></div>
                                <a href="{{ route('profile.edit') }}" wire:navigate class="flex items-center gap-3 rounded-xl px-3 py-2 text-body-md hover:bg-surface-elevated">
                                    <span class="material-symbols-outlined text-[20px] text-on-surface-variant" aria-hidden="true">settings</span>{{ __('Pengaturan') }}
                                </a>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-3 rounded-xl px-3 py-2 text-left text-body-md hover:bg-surface-elevated" data-test="logout-button">
                                        <span class="material-symbols-outlined text-[20px] text-on-surface-variant" aria-hidden="true">logout</span>{{ __('Keluar') }}
                                    </button>
                                </form>
                            </div>
                        </details>
                    </div>
                </div>

                <main class="px-4 py-5 sm:px-5">
                    {{-- ===== Topbar ===== --}}
                    <div class="mb-5 flex flex-wrap items-center gap-4 sm:mb-0">
                        <div class="min-w-52">
                            @if ($isDashboard)
                                <h1 class="text-headline-md font-semibold">{{ __('Selamat datang kembali,') }} <span class="text-primary-bright">{{ $roleLabel }}</span> <span class="material-symbols-outlined align-middle text-[22px] text-amber" aria-hidden="true">waving_hand</span></h1>
                                <p class="mt-0.5 text-body-sm text-on-surface-variant">{{ $isAdmin ? __('Ini yang terjadi di bengkel hari ini.') : __('Pekerjaan service Anda hari ini.') }}</p>
                            @elseif ($crumbs)
                                <nav class="flex flex-wrap items-center gap-1.5 text-label-md" aria-label="Breadcrumb">
                                    @foreach ($crumbs as $i => $crumb)
                                        @if ($i > 0)
                                            <span class="material-symbols-outlined text-[16px] text-on-surface-variant" aria-hidden="true">chevron_right</span>
                                        @endif
                                        @if ($crumb[1] && $i < count($crumbs) - 1)
                                            <a href="{{ $crumb[1] }}" wire:navigate class="text-on-surface-variant hover:text-on-surface">{{ $crumb[0] }}</a>
                                        @else
                                            <span class="font-semibold text-on-surface" aria-current="page">{{ $crumb[0] }}</span>
                                        @endif
                                    @endforeach
                                </nav>
                            @endif
                        </div>
                        <div class="order-3 w-full sm:order-2 sm:w-auto sm:flex-1 sm:px-4">
                            <livewire:global-search />
                        </div>
                        <div class="order-2 ml-auto flex items-center gap-3 sm:order-3 sm:ml-0">
                            <button type="button" aria-label="{{ __('Appearance — mode terang/gelap') }}" title="{{ __('Appearance — mode terang/gelap') }}" class="theme-toggle hidden size-11 items-center justify-center rounded-full border border-outline-variant bg-surface-elevated md:flex">
                                <span class="icon-sun"><span class="material-symbols-outlined" aria-hidden="true">light_mode</span></span>
                                <span class="icon-moon"><span class="material-symbols-outlined" aria-hidden="true">dark_mode</span></span>
                            </button>
                        </div>
                    </div>

                    {{ $slot }}
                </main>
                <div class="h-19 md:hidden" aria-hidden="true"></div>
            </div>
        </div>

        {{-- ===== Bottom navbar mobile: 3 menu utama + Menu ===== --}}
        <div x-data="{ menuOpen: false }">
            <nav class="bottom-nav" aria-label="{{ __('Navigasi utama') }}">
                @foreach ($bottomPrimary as $item)
                    <a href="{{ $item['href'] }}" wire:navigate class="bottom-nav-link{{ $item['active'] ? ' bottom-nav-active' : '' }}" @if ($item['active']) aria-current="page" @endif>
                        <span class="relative inline-flex">
                            <span class="material-symbols-outlined{{ $item['active'] ? ' fill' : '' }}" aria-hidden="true">{{ $item['icon'] }}</span>
                            @if ($item['key'] === 'claims')
                                <livewire:pending-claim-badge variant="overlay" />
                            @endif
                        </span>
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
                @if (! empty($bottomRest))
                    <button type="button" @click="menuOpen = true" class="bottom-nav-link{{ $restActive ? ' bottom-nav-active' : '' }}" aria-haspopup="dialog">
                        <span class="material-symbols-outlined{{ $restActive ? ' fill' : '' }}" aria-hidden="true">apps</span>
                        <span>{{ __('Menu') }}</span>
                    </button>
                @endif
            </nav>

            @if (! empty($bottomRest))
                <div x-show="menuOpen" style="display: none" @keydown.escape.window="menuOpen = false" class="fixed inset-0 z-50 md:hidden" role="dialog" aria-modal="true" aria-label="{{ __('Menu navigasi') }}">
                    <div @click="menuOpen = false" class="absolute inset-0 bg-black/60"></div>
                    <div class="absolute inset-x-0 bottom-0 rounded-t-3xl border-t border-outline-variant bg-surface-sidebar p-4 pb-6 shadow-2xl">
                        <div class="mb-2 flex items-center justify-between px-1">
                            <p class="text-title-sm font-bold">{{ __('Menu Lainnya') }}</p>
                            <button type="button" @click="menuOpen = false" aria-label="{{ __('Tutup menu') }}" class="flex size-9 items-center justify-center rounded-full text-on-surface-variant transition hover:text-on-surface">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
                            </button>
                        </div>
                        <div class="flex flex-col">
                            @foreach ($bottomRest as $item)
                                <a href="{{ $item['href'] }}" wire:navigate @click="menuOpen = false" class="flex items-center gap-3 rounded-2xl px-3 py-3 {{ $item['active'] ? 'bg-surface-elevated font-bold text-primary-bright' : 'font-medium' }}">
                                    <span class="material-symbols-outlined{{ $item['active'] ? ' fill' : '' }} text-[22px]" aria-hidden="true">{{ $item['icon'] }}</span>
                                    <span class="text-body-md">{{ $item['label'] }}</span>
                                    @if ($item['active']) <span class="ml-auto text-label-md">{{ __('Sedang dibuka') }}</span> @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
        <script>
            window.__asiabautTheme = window.__asiabautTheme || (function () {
                function saved() {
                    try { return localStorage.getItem('asiabaut-theme'); } catch (e) { return null; }
                }
                function resolve(t) {
                    return (t === 'light' || t === 'dark') ? t : (t === 'system' ? (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark') : 'dark');
                }
                function apply(t) {
                    var h = document.documentElement;
                    var d = resolve(t);
                    h.dataset.theme = d;
                    h.classList.toggle('dark', d === 'dark');
                }
                document.addEventListener('click', function (e) {
                    var b = e.target.closest('.theme-toggle');
                    if (!b) return;
                    var n = document.documentElement.dataset.theme === 'light' ? 'dark' : 'light';
                    try { localStorage.setItem('asiabaut-theme', n); } catch (err) {}
                    apply(n);
                });
                document.addEventListener('livewire:navigated', function () { apply(saved()); });
                return true;
            })();
        </script>
        <script>
            window.__asiabautSearchKey = window.__asiabautSearchKey || (function () {
                document.addEventListener('keydown', function (e) {
                    if (e.key !== '/' || e.metaKey || e.ctrlKey || e.altKey) return;
                    var t = e.target;
                    if (t && (t.tagName === 'INPUT' || t.tagName === 'TEXTAREA' || t.tagName === 'SELECT' || t.isContentEditable)) return;
                    var input = document.getElementById('cari-global');
                    if (input) { e.preventDefault(); input.focus(); }
                });
                return true;
            })();
        </script>
    </body>
</html>
