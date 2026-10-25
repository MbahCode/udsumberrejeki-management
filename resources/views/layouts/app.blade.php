@php
    $nav = [
        [
            'label' => 'Dashboard',
            'icon' => 'home',
            'url' => route('dashboard'),
            'active' => 'dashboard',
        ],
        [
            'label' => 'Panen Garam Krosok',
            'icon' => 'sun',
            'url' => route('krosok.panen.index'),
            'active' => 'krosok.panen.*',
        ],
        [
            'label' => 'Pembelian Krosok',
            'icon' => 'truck',
            'url' => route('krosok.pembelian.index'),
            'active' => 'krosok.pembelian.*',
        ],
        [
            'label' => 'Produksi Garam',
            'icon' => 'cog',
            'url' => route('krosok.produksi.index'),
            'active' => 'krosok.produksi.*',
        ],
        [
            'label' => 'Stok Garam',
            'icon' => 'archive',
            'url' => route('krosok.stok.index'),
            'active' => 'krosok.stok.*',
        ],
        [
            'label' => 'Stok Produk Jadi',
            'icon' => 'cube',
            'url' => route('produk-jadi.stok.index'),
            'active' => 'produk-jadi.*',
        ],
        [
            'label' => 'Penjualan',
            'icon' => 'receipt',
            'url' => route('penjualan.index'),
            'active' => 'penjualan.*',
        ],
        [
            'label' => 'Keuangan',
            'icon' => 'wallet',
            'url' => route('keuangan.kas.index'),
            'active' => 'keuangan.kas.*',
        ],
        [
            'label' => 'Utang & Piutang',
            'icon' => 'banknotes',
            'url' => route('utang-piutang.index'),
            'active' => 'utang-piutang.*',
        ],
        [
            'label' => 'Laporan',
            'icon' => 'chart-bar',
            'active' => 'laporan.keuangan*|laporan.utang-piutang*',
            'items' => [
                ['label' => 'Laporan Keuangan', 'icon' => 'document', 'url' => route('laporan.keuangan'), 'active' => 'laporan.keuangan*'],
                ['label' => 'Laporan Utang & Piutang', 'icon' => 'document', 'url' => route('laporan.utang-piutang'), 'active' => 'laporan.utang-piutang*'],
            ],
        ],
        [
            'label' => 'Master Data',
            'icon' => 'collection',
            'active' => 'master.*',
            'items' => [
                ['label' => 'Petani', 'icon' => 'user-group', 'url' => route('master.petani.index'), 'active' => 'master.petani.*'],
                ['label' => 'Supplier', 'icon' => 'truck', 'url' => route('master.supplier.index'), 'active' => 'master.supplier.*'],
                ['label' => 'Customer', 'icon' => 'users', 'url' => route('master.customer.index'), 'active' => 'master.customer.*'],
                ['label' => 'Produk', 'icon' => 'cube', 'url' => route('master.produk.index'), 'active' => 'master.produk.*'],
            ],
        ],
    ];

    $sectionLabel = match (true) {
        request()->routeIs('krosok.panen.*') => 'Panen Garam Krosok',
        request()->routeIs('krosok.pembelian.*') => 'Pembelian Krosok',
        request()->routeIs('krosok.produksi.*') => 'Produksi Garam',
        request()->routeIs('krosok.stok.*') => 'Stok Garam',
        request()->routeIs('produk-jadi.*') => 'Stok Produk Jadi',
        request()->routeIs('penjualan.*') => 'Penjualan',
        request()->routeIs('keuangan.kas.*') => 'Keuangan',
        request()->routeIs('utang-piutang.*') => 'Utang & Piutang',
        request()->routeIs('laporan.*') => 'Laporan',
        request()->routeIs('master.*') => 'Master Data',
        default => null,
    };
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - UD Sumber Rejeki</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-50 text-slate-700 antialiased">
    <div class="min-h-screen lg:flex">
        {{-- Sidebar --}}
            <aside id="sidebar"
                class="fixed inset-y-0 left-0 z-40 w-60 -translate-x-full bg-gradient-to-b from-navy-800 to-navy-950 text-slate-300 transition-transform duration-200 ease-out lg:static lg:translate-x-0 lg:shrink-0">
                <div class="flex h-full flex-col">
                    {{-- Brand --}}
                    <div class="flex items-center gap-3 px-5 py-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand-400 to-sky-500 text-white shadow-lg shadow-brand-500/30">
                            <x-icon name="droplet" class="h-6 w-6" />
                        </span>
                        <div class="leading-tight">
                            <p class="text-sm font-semibold tracking-wide text-white">UD. SUMBER REJEKI</p>
                            <p class="text-[11px] text-brand-200/80">Manajemen Garam</p>
                        </div>
                    <button type="button" data-sidebar-close class="ml-auto text-slate-400 hover:text-white lg:hidden">
                        <x-icon name="close" class="h-5 w-5" />
                    </button>
                </div>

                {{-- Navigation --}}
                <nav class="flex-1 space-y-2 overflow-y-auto px-3 pb-6">
                    @foreach ($nav as $index => $group)
                        @if (empty($group['items']))
                            <a href="{{ $group['url'] }}"
                                class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->routeIs($group['active']) ? 'bg-brand-500/20 text-brand-100' : 'text-slate-300 hover:bg-navy-700/60 hover:text-white' }}">
                                <x-icon :name="$group['icon']" class="h-5 w-5 shrink-0" />
                                <span>{{ $group['label'] }}</span>
                            </a>
                        @else
                            @php $groupOpen = request()->routeIs($group['active']); @endphp
                            <div>
                                <button type="button" data-nav-toggle="nav-group-{{ $index }}"
                                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ $groupOpen ? 'text-white' : 'text-slate-300 hover:bg-navy-700/60 hover:text-white' }}"
                                    aria-expanded="{{ $groupOpen ? 'true' : 'false' }}">
                                    <x-icon :name="$group['icon']" class="h-5 w-5 shrink-0" />
                                    <span class="flex-1 text-left">{{ $group['label'] }}</span>
                                    <x-icon name="chevron-down" class="h-4 w-4 shrink-0 transition-transform duration-200 {{ $groupOpen ? 'rotate-180' : '' }}" />
                                </button>
                                <div id="nav-group-{{ $index }}" class="{{ $groupOpen ? '' : 'hidden' }} mt-1 space-y-0.5 pl-6">
                                    @foreach ($group['items'] as $item)
                                        <a href="{{ $item['url'] }}"
                                            class="flex items-center gap-2.5 rounded-lg px-3 py-2 text-[13px] transition {{ request()->routeIs($item['active']) ? 'bg-brand-500/20 font-medium text-brand-100' : 'text-slate-400 hover:bg-navy-700/60 hover:text-white' }}">
                                            <x-icon :name="$item['icon']" class="h-4 w-4 shrink-0" />
                                            <span>{{ $item['label'] }}</span>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @endforeach
                </nav>
            </div>
        </aside>

        {{-- Backdrop (mobile) --}}
        <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-slate-900/50 lg:hidden"></div>

        {{-- Main --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Header --}}
            <header class="sticky top-0 z-20 flex h-16 items-center gap-4 border-b border-slate-200 bg-white px-4 sm:px-6">
                <button type="button" data-sidebar-open class="text-slate-500 hover:text-slate-800 lg:hidden">
                    <x-icon name="menu" class="h-6 w-6" />
                </button>

                {{-- Breadcrumb --}}
                <nav class="flex min-w-0 items-center gap-2 text-sm" aria-label="Breadcrumb">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-1 text-slate-400 hover:text-brand-600">
                        <x-icon name="home" class="h-4 w-4" />
                        <span class="hidden sm:inline">Dashboard</span>
                    </a>
                    @if ($sectionLabel)
                        <span class="text-slate-300">/</span>
                        <span class="truncate text-slate-500">{{ $sectionLabel }}</span>
                    @endif
                    <span class="text-slate-300">/</span>
                    <span class="truncate font-medium text-slate-700">@yield('title', 'Dashboard')</span>
                </nav>

                {{-- User --}}
                <div class="relative ml-auto" data-user-menu>
                    <button type="button" data-user-menu-toggle aria-expanded="false"
                        class="flex items-center gap-3 rounded-xl px-2 py-1 transition hover:bg-brand-50/70">
                        <div class="hidden text-right sm:block">
                            <p class="text-sm font-medium leading-tight text-slate-700">{{ auth()->user()?->name }}</p>
                            <p class="text-xs capitalize leading-tight text-slate-400">{{ auth()->user()?->role ?? 'pengguna' }}</p>
                        </div>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-brand-100 to-sky-100 text-sm font-semibold text-brand-700 ring-1 ring-brand-200/60">
                            {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
                        </span>
                        <x-icon name="chevron-down" class="hidden h-4 w-4 text-slate-400 sm:block" />
                    </button>

                    <div data-user-menu-panel
                        class="absolute right-0 z-30 mt-2 hidden w-56 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-lg shadow-slate-900/5">
                        <div class="border-b border-slate-100 px-4 py-3">
                            <p class="truncate text-sm font-semibold text-slate-700">{{ auth()->user()?->name }}</p>
                            <p class="truncate text-xs text-slate-400">{{ auth()->user()?->email ?? '-' }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}"
                            class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-600 transition hover:bg-slate-50 hover:text-slate-800">
                            <x-icon name="user" class="h-4 w-4" />
                            <span>Profil Saya</span>
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="flex w-full items-center gap-2.5 px-4 py-2.5 text-left text-sm text-red-600 transition hover:bg-red-50">
                                <x-icon name="logout" class="h-4 w-4" />
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 bg-surface-50 px-4 py-6 sm:px-6 lg:px-8">
                <div class="mx-auto w-full max-w-screen-2xl">
                    {{-- Page title --}}
                    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                        <div class="min-w-0">
                            <h1 class="text-xl font-semibold tracking-tight text-slate-800 sm:text-2xl">@yield('title', 'Dashboard')</h1>
                            @hasSection('subtitle')
                                <p class="mt-1 text-sm text-slate-500">@yield('subtitle')</p>
                            @endif
                        </div>
                        @hasSection('actions')
                            <div class="flex flex-wrap items-center gap-2">@yield('actions')</div>
                        @endif
                    </div>

                    @if (session('success'))
                        <div class="mb-4 flex items-start gap-2 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
                            <x-icon name="document" class="h-5 w-5 shrink-0 text-green-600" />
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 flex items-start gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                            <x-icon name="close" class="h-5 w-5 shrink-0 text-red-600" />
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }

            document.querySelectorAll('[data-sidebar-open]').forEach(function (el) {
                el.addEventListener('click', openSidebar);
            });
            document.querySelectorAll('[data-sidebar-close], #sidebar-backdrop').forEach(function (el) {
                el.addEventListener('click', closeSidebar);
            });

            document.querySelectorAll('[data-nav-toggle]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const panel = document.getElementById(btn.dataset.navToggle);
                    const chevron = btn.querySelector('svg:last-of-type');
                    if (!panel) return;
                    const isHidden = panel.classList.toggle('hidden');
                    btn.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
                    if (chevron) chevron.classList.toggle('rotate-180', !isHidden);
                });
            });

            // Focus fix: sebut angka nol agar langsung bisa diganti tanpa hapus manual
            document.querySelectorAll('input[type="number"]').forEach(function (el) {
                el.addEventListener('focus', function () {
                    if (el.value === '0' || el.value === '0.00' || el.value === '0.0') {
                        el.select();
                    }
                });
            });

            // Dropdown menu pengguna
            document.querySelectorAll('[data-user-menu]').forEach(function (menu) {
                const toggle = menu.querySelector('[data-user-menu-toggle]');
                const panel = menu.querySelector('[data-user-menu-panel]');
                if (!toggle || !panel) return;

                toggle.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const isHidden = panel.classList.toggle('hidden');
                    toggle.setAttribute('aria-expanded', isHidden ? 'false' : 'true');
                });
            });

            document.addEventListener('click', function () {
                document.querySelectorAll('[data-user-menu-panel]').forEach(function (panel) {
                    if (!panel.classList.contains('hidden')) {
                        panel.classList.add('hidden');
                        const toggle = panel.parentElement.querySelector('[data-user-menu-toggle]');
                        if (toggle) toggle.setAttribute('aria-expanded', 'false');
                    }
                });
            });
        })();

        // Live search + pagination tanpa reload penuh (AJAX)
        (function () {
            let loading = false;

            function swapContainer(html) {
                const doc = new DOMParser().parseFromString(html, 'text/html');
                const fresh = doc.querySelector('#table-container');
                const current = document.querySelector('#table-container');
                if (fresh && current) {
                    current.replaceWith(fresh);
                }
            }

            function fetchAndSwap(url, push) {
                if (loading) return;
                loading = true;

                const container = document.querySelector('#table-container');
                if (container) container.style.opacity = '0.5';

                fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html',
                    },
                })
                    .then(function (res) { return res.text(); })
                    .then(function (html) {
                        swapContainer(html);
                        if (push) {
                            window.history.replaceState(null, '', url);
                        }
                    })
                    .catch(function () {
                        window.location.href = url;
                    })
                    .finally(function () {
                        loading = false;
                        const c = document.querySelector('#table-container');
                        if (c) c.style.opacity = '';
                    });
            }

            document.querySelectorAll('form[data-live-search]').forEach(function (form) {
                const input = form.querySelector('[data-search-input]');
                const clear = form.querySelector('[data-search-clear]');
                let timer = null;

                function buildUrl() {
                    const params = new URLSearchParams(new FormData(form));
                    for (const [key, value] of Array.from(params.entries())) {
                        if (value === '') params.delete(key);
                    }
                    const query = params.toString();
                    return form.getAttribute('action') + (query ? '?' + query : '');
                }

                function run() {
                    fetchAndSwap(buildUrl(), true);
                }

                if (input) {
                    input.addEventListener('input', function () {
                        if (clear) clear.classList.toggle('hidden', input.value === '');
                        clearTimeout(timer);
                        timer = setTimeout(run, 300);
                    });
                }

                if (clear) {
                    clear.addEventListener('click', function () {
                        if (input) input.value = '';
                        clear.classList.add('hidden');
                        clearTimeout(timer);
                        run();
                        if (input) input.focus();
                    });
                }

                form.querySelectorAll('select').forEach(function (select) {
                    select.addEventListener('change', function () {
                        clearTimeout(timer);
                        run();
                    });
                });

                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    clearTimeout(timer);
                    run();
                });
            });

            // Delegasi klik untuk link pagination di dalam container
            document.addEventListener('click', function (e) {
                const link = e.target.closest('#table-container nav[role="navigation"] a');
                if (!link) return;
                e.preventDefault();
                fetchAndSwap(link.href, true);
            });
        })();
    </script>

    @stack('scripts')
</body>
</html>
