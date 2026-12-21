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
            'active' => 'laporan.*',
            'items' => [
                ['label' => 'Laporan Keuangan', 'icon' => 'document', 'url' => route('laporan.keuangan'), 'active' => 'laporan.keuangan*'],
                ['label' => 'Laporan Utang & Piutang', 'icon' => 'document', 'url' => route('laporan.utang-piutang'), 'active' => 'laporan.utang-piutang*'],
                ['label' => 'Rekapan Keseluruhan & Garam', 'icon' => 'table', 'url' => route('laporan.rekapan'), 'active' => 'laporan.rekapan*'],
            ],
        ],
    ];

    $sectionLabel = match (true) {
        request()->routeIs('krosok.panen.*') => 'Panen Garam Krosok',
        request()->routeIs('krosok.produksi.*') => 'Produksi Garam',
        request()->routeIs('krosok.stok.*') => 'Stok Garam',
        request()->routeIs('produk-jadi.*') => 'Stok Produk Jadi',
        request()->routeIs('penjualan.*') => 'Penjualan',
        request()->routeIs('keuangan.kas.*') => 'Keuangan',
        request()->routeIs('utang-piutang.*') => 'Utang & Piutang',
        request()->routeIs('laporan.*') => 'Laporan',
        default => null,
    };
@endphp

@if (request()->boolean('embed'))
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Detail') - UD Sumber Rejeki</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-700 antialiased">
    <div id="detail-embed" data-title="@yield('title', 'Detail')" @hasSection('subtitle') data-subtitle="@yield('subtitle')" @endif>
        @hasSection('actions')
            <div id="detail-embed-actions" class="mb-4 flex flex-wrap items-center gap-2">@yield('actions')</div>
        @endif
        <div id="detail-embed-content">
            @yield('content')
        </div>
    </div>
    @stack('scripts')
</body>
</html>
@else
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
<body class="min-h-screen bg-gradient-to-br from-surface-50 via-white to-brand-50 text-slate-700 antialiased">
    <div class="dashboard-waves" aria-hidden="true">
        <div class="absolute -left-24 top-1/4 h-72 w-72 rounded-full bg-teal-200/40 blur-3xl"></div>
        <div class="absolute -right-20 bottom-0 h-80 w-80 rounded-full bg-gold-200/50 blur-3xl"></div>
    </div>

    <div class="relative z-10 min-h-screen lg:flex">
        {{-- Sidebar --}}
            <aside id="sidebar"
                class="fixed inset-y-0 left-0 z-40 w-60 -translate-x-full border-r border-brand-100 bg-white/90 text-slate-600 shadow-xl shadow-brand-500/5 backdrop-blur-xl transition-transform duration-200 ease-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 lg:shrink-0">
                <div class="flex h-full flex-col">
                    {{-- Brand --}}
                    <div class="flex items-center gap-3 px-5 py-5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 via-teal-400 to-amber-400 text-white shadow-lg shadow-brand-500/25 ring-1 ring-white/70">
                            <x-icon name="droplet" class="h-6 w-6" />
                        </span>
                        <div class="leading-tight">
                            <p class="text-sm font-bold tracking-wide text-slate-900">UD. SUMBER REJEKI</p>
                            <p class="text-[11px] font-medium text-brand-500">Manajemen Garam</p>
                        </div>
                        <button type="button" data-sidebar-close class="ml-auto text-slate-400 transition hover:text-brand-600 lg:hidden" aria-label="Tutup menu">
                            <x-icon name="close" class="h-5 w-5" />
                        </button>
                    </div>

                    {{-- Navigation --}}
                    <nav class="flex-1 space-y-2 overflow-y-auto px-3 pb-6">
                        @foreach ($nav as $index => $group)
                            @if (empty($group['items']))
                                <a href="{{ $group['url'] }}"
                                    class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition {{ request()->routeIs($group['active']) ? 'bg-gradient-to-r from-brand-500 via-teal-500 to-cyan-500 text-white shadow-md shadow-brand-500/25 ring-1 ring-white/20' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}">
                                    <x-icon :name="$group['icon']" class="h-5 w-5 shrink-0" />
                                    <span>{{ $group['label'] }}</span>
                                    @if (request()->routeIs($group['active']))
                                        <span class="ml-auto h-1.5 w-1.5 rounded-full bg-amber-300 shadow-[0_0_8px_rgba(252,211,77,0.9)]"></span>
                                    @endif
                                </a>
                            @else
                                @php $groupOpen = request()->routeIs($group['active']); @endphp
                                <div>
                                    <button type="button" data-nav-toggle="nav-group-{{ $index }}"
                                        class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition {{ $groupOpen ? 'text-brand-700' : 'text-slate-600 hover:bg-brand-50 hover:text-brand-700' }}"
                                        aria-expanded="{{ $groupOpen ? 'true' : 'false' }}">
                                        <x-icon :name="$group['icon']" class="h-5 w-5 shrink-0" />
                                        <span class="flex-1 text-left">{{ $group['label'] }}</span>
                                        <x-icon name="chevron-down" class="h-4 w-4 shrink-0 transition-transform duration-200 {{ $groupOpen ? 'rotate-180' : '' }}" />
                                    </button>
                                    <div id="nav-group-{{ $index }}" class="{{ $groupOpen ? '' : 'hidden' }} mt-1 space-y-0.5 pl-6">
                                        @foreach ($group['items'] as $item)
                                            <a href="{{ $item['url'] }}"
                                                class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-[13px] transition {{ request()->routeIs($item['active']) ? 'bg-brand-50 font-semibold text-brand-700 ring-1 ring-brand-100' : 'text-slate-500 hover:bg-brand-50 hover:text-brand-700' }}">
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
        <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-slate-900/30 backdrop-blur-sm lg:hidden"></div>

        {{-- Main --}}
        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Header --}}
            <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-brand-100/80 bg-white/85 px-4 text-slate-700 backdrop-blur-xl sm:gap-4 sm:px-6">
                <button type="button" data-sidebar-open class="rounded-xl p-2 text-slate-500 transition hover:bg-brand-50 hover:text-brand-700 active:scale-95 lg:hidden" aria-label="Buka menu">
                    <x-icon name="menu" class="h-6 w-6" />
                </button>

                <div class="flex min-w-0 flex-col sm:hidden">
                    <span class="truncate text-[10px] font-bold uppercase tracking-wider text-brand-600">UD. Sumber Rejeki</span>
                    <span class="truncate text-sm font-semibold text-slate-800">@yield('title', 'Dashboard')</span>
                </div>

                {{-- Breadcrumb --}}
                <nav class="hidden min-w-0 items-center gap-2 text-sm sm:flex" aria-label="Breadcrumb">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-1 text-slate-400 transition hover:text-brand-600">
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
                    <button type="button" data-user-menu-toggle aria-expanded="false" class="flex items-center gap-3 rounded-xl px-2 py-1 transition hover:bg-brand-50/70">
                        <div class="hidden text-right sm:block">
                            <p class="text-sm font-medium leading-tight text-slate-700">{{ auth()->user()?->name }}</p>
                            <p class="text-xs capitalize leading-tight text-slate-400">{{ auth()->user()?->role ?? 'pengguna' }}</p>
                        </div>
                        <span class="flex h-9 w-9 items-center justify-center rounded-full bg-gradient-to-br from-brand-100 to-teal-100 text-sm font-semibold text-brand-700 ring-1 ring-brand-200/60">
                            {{ strtoupper(substr(auth()->user()?->name ?? 'U', 0, 1)) }}
                        </span>
                        <x-icon name="chevron-down" class="hidden h-4 w-4 text-slate-400 sm:block" />
                    </button>

                    <div data-user-menu-panel class="absolute right-0 z-30 mt-2 hidden w-56 overflow-hidden rounded-xl border border-slate-200 bg-white py-1 shadow-lg shadow-slate-900/5">
                        <div class="border-b border-slate-100 px-4 py-3">
                            <p class="truncate text-sm font-semibold text-slate-700">{{ auth()->user()?->name }}</p>
                            <p class="truncate text-xs text-slate-400">{{ auth()->user()?->email ?? '-' }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-slate-600 transition hover:bg-brand-50 hover:text-brand-700">
                            <x-icon name="user" class="h-4 w-4" />
                            <span>Profil Saya</span>
                        </a>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2.5 px-4 py-2.5 text-left text-sm text-red-600 transition hover:bg-red-50">
                                <x-icon name="logout" class="h-4 w-4" />
                                <span>Keluar</span>
                            </button>
                        </form>
                    </div>
                </div>
            </header>

            {{-- Content --}}
            <main class="flex-1 bg-transparent px-4 pb-28 pt-5 sm:px-6 sm:pb-8 sm:pt-6 lg:px-8">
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

                    @yield('content')
                </div>
            </main>
        </div>

        <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-brand-100 bg-white/95 px-2 pt-2 shadow-[0_-8px_24px_-12px_rgba(15,23,42,0.18)] backdrop-blur-xl lg:hidden"
            style="padding-bottom: max(0.5rem, env(safe-area-inset-bottom));"
            aria-label="Aksi cepat">
            <div class="mx-auto flex max-w-md items-center gap-1">
                <x-mobile.quick-action label="Panen" icon="sun" :href="route('krosok.panen.index')" tone="amber" />
                <x-mobile.quick-action label="Produksi" icon="cog" :href="route('krosok.produksi.index')" tone="violet" />
                <x-mobile.quick-action label="Jual" icon="receipt" :href="route('penjualan.index')" tone="emerald" />
                <x-mobile.quick-action label="Catat Kas" icon="banknotes" :href="route('keuangan.kas.index')" tone="brand" />
            </div>
        </nav>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }

            document.querySelectorAll('[data-sidebar-open]').forEach(function (el) {
                el.addEventListener('click', openSidebar);
            });
            document.querySelectorAll('[data-sidebar-close], #sidebar-backdrop').forEach(function (el) {
                el.addEventListener('click', closeSidebar);
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !sidebar.classList.contains('-translate-x-full')) {
                    closeSidebar();
                }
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

    <x-detail-modal />
    <x-edit-modal />
    <x-pdf-preview />
    <x-toast />
    <x-confirm-modal />
    <script>
        // Global modal helpers (add/edit forms, etc.)
        window.openModal = function (id) {
            const m = document.getElementById(id);
            if (!m) return;
            m.classList.remove('hidden');
            m.classList.add('flex');
            document.body.classList.add('overflow-hidden');
            document.dispatchEvent(new CustomEvent('modal:opened', { detail: { id: id } }));
            const first = m.querySelector('input:not([type="hidden"]), select, textarea');
            if (first) setTimeout(function () { first.focus(); }, 60);
        };
        window.closeModal = function (id) {
            const m = document.getElementById(id);
            if (!m) return;
            m.classList.add('hidden');
            m.classList.remove('flex');
            if (!document.querySelector('.fixed.inset-0.flex:not(.hidden)')) {
                document.body.classList.remove('overflow-hidden');
            }
            document.dispatchEvent(new CustomEvent('modal:closed', { detail: { id: id } }));
        };
        document.addEventListener('click', function (e) {
            const opener = e.target.closest('[data-modal-open]');
            if (opener) { e.preventDefault(); window.openModal(opener.getAttribute('data-modal-open')); return; }
            const closer = e.target.closest('[data-modal-close]');
            if (closer) { e.preventDefault(); window.closeModal(closer.getAttribute('data-modal-close')); return; }
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                const confirmModal = document.getElementById('confirm-modal');
                if (confirmModal && !confirmModal.classList.contains('hidden')) return;
                const openModals = document.querySelectorAll('[data-modal].flex:not(.hidden)');
                if (openModals.length) {
                    window.closeModal(openModals[openModals.length - 1].id);
                }
            }
        });
    </script>
    <script>
        (function () {
            function dismissToast(toast) {
                if (!toast || toast.dataset.toastDismissed === '1') return;
                toast.dataset.toastDismissed = '1';
                toast.classList.add('opacity-0', '-translate-y-2');
                setTimeout(function () { toast.remove(); }, 300);
            }

            function scheduleToast(toast) {
                if (toast.dataset.toastScheduled === '1') return;
                toast.dataset.toastScheduled = '1';
                const type = toast.dataset.toastType || 'info';
                const timeout = Number(toast.dataset.toastTimeout || (type === 'error' ? 7000 : 4500));
                setTimeout(function () { dismissToast(toast); }, timeout);
            }

            document.querySelectorAll('[data-toast-item]').forEach(scheduleToast);
            document.addEventListener('click', function (e) {
                const close = e.target.closest('[data-toast-close]');
                if (!close) return;
                dismissToast(close.closest('[data-toast-item]'));
            });
        })();
    </script>
    <script>
        // Detail popup: loads the show page in embed mode without leaving the current page.
        (function () {
            const modal = document.getElementById('detail-modal');
            if (!modal) return;

            const contentEl = document.getElementById('detail-modal-content');
            const actionsEl = document.getElementById('detail-modal-actions');
            const loadingEl = document.getElementById('detail-modal-loading');
            const errorEl = document.getElementById('detail-modal-error');
            const retryEl = document.getElementById('detail-modal-retry');
            const openPageEl = document.getElementById('detail-modal-open-page');
            const titleEl = document.getElementById('detail-modal-title');
            const subtitleEl = document.getElementById('detail-modal-subtitle');

            if (!contentEl || !actionsEl || !loadingEl || !errorEl) return;

            let controller = null;
            let requestNumber = 0;
            let lastTrigger = null;
            let currentUrl = null;

            function clearDetail() {
                contentEl.innerHTML = '';
                actionsEl.innerHTML = '';
                actionsEl.classList.add('hidden');
            }

            function setLoading() {
                clearDetail();
                loadingEl.classList.remove('hidden');
                errorEl.classList.add('hidden');
                titleEl.textContent = 'Memuat detail...';
                if (subtitleEl) {
                    subtitleEl.textContent = '';
                    subtitleEl.classList.add('hidden');
                }
            }

            function setError(url) {
                loadingEl.classList.add('hidden');
                clearDetail();
                errorEl.classList.remove('hidden');
                titleEl.textContent = 'Gagal Memuat Detail';
                if (subtitleEl) {
                    subtitleEl.textContent = 'Periksa koneksi Anda lalu coba lagi.';
                    subtitleEl.classList.remove('hidden');
                }
                if (openPageEl) openPageEl.href = url;
            }

            function runScripts(doc) {
                doc.querySelectorAll('body > script').forEach(function (oldScript) {
                    const script = document.createElement('script');
                    Array.from(oldScript.attributes).forEach(function (attr) {
                        script.setAttribute(attr.name, attr.value);
                    });
                    script.textContent = oldScript.textContent;
                    contentEl.appendChild(script);
                });
            }

            async function loadDetail(url) {
                if (controller) controller.abort();
                const myRequest = ++requestNumber;
                controller = new AbortController();
                currentUrl = url;

                setLoading();

                const target = new URL(url, window.location.href);
                target.searchParams.set('embed', '1');

                try {
                    const response = await fetch(target.toString(), {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'text/html',
                        },
                        credentials: 'same-origin',
                        signal: controller.signal,
                    });

                    if (!response.ok) throw new Error('Detail request failed');
                    const html = await response.text();
                    if (myRequest !== requestNumber) return;

                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const root = doc.getElementById('detail-embed');
                    if (!root) throw new Error('Detail content not found');

                    titleEl.textContent = root.dataset.title || 'Detail';
                    if (subtitleEl) {
                        const subtitle = root.dataset.subtitle || '';
                        subtitleEl.textContent = subtitle;
                        subtitleEl.classList.toggle('hidden', subtitle === '');
                    }

                    const actionsRoot = doc.getElementById('detail-embed-actions');
                    if (actionsRoot && actionsRoot.innerHTML.trim() !== '') {
                        actionsEl.innerHTML = actionsRoot.innerHTML;
                        actionsEl.classList.remove('hidden');
                    }

                    const contentRoot = doc.getElementById('detail-embed-content');
                    contentEl.innerHTML = contentRoot ? contentRoot.innerHTML : '';
                    runScripts(doc);

                    loadingEl.classList.add('hidden');
                    errorEl.classList.add('hidden');

                    setTimeout(function () {
                        const firstFocusable = contentEl.querySelector(
                            'a[href], button:not([disabled]), input:not([type="hidden"]):not([disabled]), select, textarea'
                        );
                        if (firstFocusable) {
                            firstFocusable.focus({ preventScroll: true });
                        } else {
                            modal.querySelector('button[data-modal-close]')?.focus();
                        }
                    }, 30);
                } catch (error) {
                    if (error.name === 'AbortError' || myRequest !== requestNumber) return;
                    setError(url);
                }
            }

            document.addEventListener('click', function (e) {
                const trigger = e.target.closest('[data-detail-open]');
                if (!trigger) return;
                if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

                const url = trigger.getAttribute('href') || trigger.dataset.detailOpen;
                if (!url) return;

                e.preventDefault();
                if (modal.classList.contains('hidden')) lastTrigger = trigger;
                window.openModal('detail-modal');
                loadDetail(url);
            });

            document.addEventListener('click', function (e) {
                const dismiss = e.target.closest('#detail-modal [data-detail-dismiss]');
                if (!dismiss) return;
                e.preventDefault();
                window.closeModal('detail-modal');
            });

            retryEl?.addEventListener('click', function () {
                if (currentUrl) loadDetail(currentUrl);
            });

            document.addEventListener('modal:closed', function (e) {
                if (e.detail.id !== 'detail-modal') return;
                requestNumber++;
                if (controller) controller.abort();
                clearDetail();
                loadingEl.classList.add('hidden');
                errorEl.classList.add('hidden');
                if (lastTrigger && document.contains(lastTrigger)) {
                    lastTrigger.focus({ preventScroll: true });
                }
                lastTrigger = null;
                currentUrl = null;
            });
        })();
    </script>
    <script>
        // Edit popup: loads the edit form in embed mode without leaving the current page.
        (function () {
            const modal = document.getElementById('edit-modal');
            if (!modal) return;

            const contentEl = document.getElementById('edit-modal-content');
            const loadingEl = document.getElementById('edit-modal-loading');
            const errorEl = document.getElementById('edit-modal-error');
            const retryEl = document.getElementById('edit-modal-retry');
            const openPageEl = document.getElementById('edit-modal-open-page');
            const titleEl = document.getElementById('edit-modal-title');
            const subtitleEl = document.getElementById('edit-modal-subtitle');

            if (!contentEl || !loadingEl || !errorEl) return;

            let controller = null;
            let requestNumber = 0;
            let lastTrigger = null;
            let currentUrl = null;

            function clearEdit() {
                contentEl.innerHTML = '';
            }

            function setLoading() {
                clearEdit();
                loadingEl.classList.remove('hidden');
                errorEl.classList.add('hidden');
                titleEl.textContent = 'Memuat form edit...';
                if (subtitleEl) {
                    subtitleEl.textContent = '';
                    subtitleEl.classList.add('hidden');
                }
            }

            function setError(url) {
                loadingEl.classList.add('hidden');
                clearEdit();
                errorEl.classList.remove('hidden');
                titleEl.textContent = 'Form Edit Tidak Dapat Dimuat';
                if (subtitleEl) {
                    subtitleEl.textContent = 'Periksa koneksi Anda lalu coba lagi.';
                    subtitleEl.classList.remove('hidden');
                }
                if (openPageEl) openPageEl.href = url;
            }

            function runScripts(doc) {
                doc.querySelectorAll('body > script').forEach(function (oldScript) {
                    const script = document.createElement('script');
                    Array.from(oldScript.attributes).forEach(function (attr) {
                        script.setAttribute(attr.name, attr.value);
                    });
                    script.textContent = oldScript.textContent;
                    contentEl.appendChild(script);
                });
            }

            async function loadEdit(url) {
                if (controller) controller.abort();
                const myRequest = ++requestNumber;
                controller = new AbortController();
                currentUrl = url;

                setLoading();

                const target = new URL(url, window.location.href);
                target.searchParams.set('embed', '1');

                try {
                    const response = await fetch(target.toString(), {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'text/html',
                        },
                        credentials: 'same-origin',
                        signal: controller.signal,
                    });

                    if (!response.ok) throw new Error('Edit request failed');
                    const html = await response.text();
                    if (myRequest !== requestNumber) return;

                    const doc = new DOMParser().parseFromString(html, 'text/html');
                    const root = doc.getElementById('detail-embed');
                    if (!root) throw new Error('Edit content not found');

                    titleEl.textContent = root.dataset.title || 'Edit';
                    if (subtitleEl) {
                        const subtitle = root.dataset.subtitle || '';
                        subtitleEl.textContent = subtitle;
                        subtitleEl.classList.toggle('hidden', subtitle === '');
                    }

                    const contentRoot = doc.getElementById('detail-embed-content');
                    contentEl.innerHTML = contentRoot ? contentRoot.innerHTML : '';
                    runScripts(doc);

                    loadingEl.classList.add('hidden');
                    errorEl.classList.add('hidden');

                    setTimeout(function () {
                        const firstField = contentEl.querySelector(
                            'input:not([type="hidden"]):not([disabled]):not([readonly]), select, textarea'
                        );
                        if (firstField) {
                            firstField.focus({ preventScroll: true });
                        } else {
                            modal.querySelector('button[data-modal-close]')?.focus();
                        }
                    }, 30);
                } catch (error) {
                    if (error.name === 'AbortError' || myRequest !== requestNumber) return;
                    setError(url);
                }
            }

            document.addEventListener('click', function (e) {
                const trigger = e.target.closest('[data-edit-open]');
                if (!trigger) return;
                if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;

                const url = trigger.getAttribute('href') || trigger.dataset.editOpen;
                if (!url) return;

                e.preventDefault();
                if (modal.classList.contains('hidden')) lastTrigger = trigger;
                window.openModal('edit-modal');
                loadEdit(url);
            });

            document.addEventListener('click', function (e) {
                const cancel = e.target.closest('#edit-modal [data-edit-cancel]');
                if (!cancel) return;
                e.preventDefault();
                window.closeModal('edit-modal');
            });

            retryEl?.addEventListener('click', function () {
                if (currentUrl) loadEdit(currentUrl);
            });

            document.addEventListener('modal:closed', function (e) {
                if (e.detail.id !== 'edit-modal') return;
                requestNumber++;
                if (controller) controller.abort();
                clearEdit();
                loadingEl.classList.add('hidden');
                errorEl.classList.add('hidden');
                if (lastTrigger && document.contains(lastTrigger)) {
                    lastTrigger.focus({ preventScroll: true });
                }
                lastTrigger = null;
                currentUrl = null;
            });
        })();
    </script>
    <script>
        // Upload proof preview and client-side validation.
        (function () {
            const allowedTypes = ['image/jpeg', 'image/png', 'image/webp'];
            const allowedExtensions = /\.(jpe?g|png|webp)$/i;
            const maxSize = 3 * 1024 * 1024;

            function formatSize(bytes) {
                if (bytes >= 1024 * 1024) return (bytes / (1024 * 1024)).toFixed(2).replace('.', ',') + ' MB';
                return Math.max(1, Math.round(bytes / 1024)) + ' KB';
            }

            function clearField(field) {
                const feedback = field.querySelector('[data-proof-feedback]');
                if (feedback) {
                    feedback.innerHTML = '';
                    feedback.classList.add('hidden');
                }
                if (field._proofObjectUrl) {
                    URL.revokeObjectURL(field._proofObjectUrl);
                    field._proofObjectUrl = null;
                }
            }

            function showError(field, message) {
                const feedback = field.querySelector('[data-proof-feedback]');
                if (!feedback) return;
                feedback.innerHTML = '';
                const error = document.createElement('p');
                error.className = 'flex items-center gap-1.5 text-[11px] font-medium text-red-600';
                error.setAttribute('role', 'alert');
                error.textContent = message;
                feedback.appendChild(error);
                feedback.classList.remove('hidden');
            }

            function showPreview(field, file, objectUrl) {
                const feedback = field.querySelector('[data-proof-feedback]');
                if (!feedback) return;
                feedback.innerHTML = '';

                const wrapper = document.createElement('div');
                wrapper.className = 'flex items-center gap-2.5 rounded-lg border border-emerald-200 bg-emerald-50 p-2';

                const image = document.createElement('img');
                image.src = objectUrl;
                image.alt = 'Pratinjau foto bukti';
                image.className = 'h-12 w-12 shrink-0 rounded-md border border-emerald-200 bg-white object-cover';

                const info = document.createElement('div');
                info.className = 'min-w-0 flex-1';

                const title = document.createElement('p');
                title.className = 'flex items-center gap-1 text-[11px] font-semibold text-emerald-700';
                title.innerHTML = '<svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>';
                const titleText = document.createElement('span');
                titleText.textContent = field.dataset.proofExisting === '1' ? 'Siap mengganti bukti' : 'Siap diunggah';
                title.appendChild(titleText);

                const name = document.createElement('p');
                name.className = 'truncate text-[11px] text-slate-600';
                name.title = file.name;
                name.textContent = file.name;

                const size = document.createElement('p');
                size.className = 'text-[10px] text-slate-400';
                size.textContent = formatSize(file.size);

                info.appendChild(title);
                info.appendChild(name);
                info.appendChild(size);
                wrapper.appendChild(image);
                wrapper.appendChild(info);

                feedback.appendChild(wrapper);
                feedback.classList.remove('hidden');
            }

            document.addEventListener('change', function (e) {
                const input = e.target.closest('[data-proof-input]');
                if (!input) return;
                const field = input.closest('[data-proof-field]');
                if (!field) return;

                clearField(field);
                const file = input.files && input.files[0];
                if (!file) return;

                const validType = allowedTypes.includes(file.type) || allowedExtensions.test(file.name);
                if (!validType) {
                    input.value = '';
                    showError(field, 'Format foto harus JPG, PNG, atau WEBP.');
                    return;
                }
                if (file.size > maxSize) {
                    input.value = '';
                    showError(field, 'Ukuran foto melebihi batas 3 MB.');
                    return;
                }

                const objectUrl = URL.createObjectURL(file);
                field._proofObjectUrl = objectUrl;
                showPreview(field, file, objectUrl);
            });
        })();
    </script>
    <script>
        // Side drawer for inline PDF previews.
        (function () {
            const drawer = document.getElementById('pdf-preview');
            if (!drawer) return;

            const frame = document.getElementById('pdf-preview-frame');
            const loadingEl = document.getElementById('pdf-preview-loading');
            const fallbackEl = document.getElementById('pdf-preview-fallback');
            const titleEl = document.getElementById('pdf-preview-title');
            const openLink = document.getElementById('pdf-preview-open');
            const downloadLink = document.getElementById('pdf-preview-download');

            if (!frame || !loadingEl || !titleEl || !openLink || !downloadLink) return;

            let lastTrigger = null;
            let currentUrl = null;

            function closeDrawer() {
                if (drawer.classList.contains('hidden')) return;
                drawer.classList.add('hidden');
                drawer.classList.remove('flex');
                frame.src = 'about:blank';
                loadingEl.classList.add('hidden');
                fallbackEl?.classList.add('hidden');
                if (!document.querySelector('.fixed.inset-0.flex:not(.hidden)')) {
                    document.body.classList.remove('overflow-hidden');
                }
                if (lastTrigger && document.contains(lastTrigger)) {
                    lastTrigger.focus({ preventScroll: true });
                }
                lastTrigger = null;
                currentUrl = null;
            }

            function openDrawer(url, title, trigger) {
                let parsed;
                try {
                    parsed = new URL(url, window.location.href);
                } catch (error) {
                    window.location.href = url;
                    return;
                }

                if (parsed.origin !== window.location.origin) {
                    window.open(parsed.toString(), '_blank', 'noopener');
                    return;
                }

                lastTrigger = trigger || document.activeElement;
                currentUrl = parsed.toString();
                const downloadUrl = new URL(currentUrl);
                downloadUrl.searchParams.set('download', '1');

                titleEl.textContent = title || 'Pratinjau PDF';
                openLink.href = currentUrl;
                downloadLink.href = downloadUrl.toString();

                drawer.classList.remove('hidden');
                drawer.classList.add('flex');
                document.body.classList.add('overflow-hidden');
                loadingEl.classList.remove('hidden');
                fallbackEl?.classList.add('hidden');
                frame.classList.add('opacity-0');
                frame.src = currentUrl;

                setTimeout(function () {
                    drawer.querySelector('button[data-pdf-close]')?.focus();
                }, 30);
            }

            frame.addEventListener('load', function () {
                if (!currentUrl || frame.src === 'about:blank') return;
                loadingEl.classList.add('hidden');
                frame.classList.remove('opacity-0');
            });

            frame.addEventListener('error', function () {
                loadingEl.classList.add('hidden');
                fallbackEl?.classList.remove('hidden');
            });

            document.addEventListener('click', function (e) {
                const trigger = e.target.closest('[data-pdf-preview]');
                if (trigger) {
                    if (e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
                    e.preventDefault();
                    openDrawer(trigger.getAttribute('href'), trigger.dataset.pdfTitle, trigger);
                    return;
                }

                const closer = e.target.closest('[data-pdf-close]');
                if (closer && drawer.contains(closer)) {
                    e.preventDefault();
                    closeDrawer();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !drawer.classList.contains('hidden')) {
                    closeDrawer();
                }
            });
        })();
    </script>
    <script>
        (function () {
            // Confirm delete modal — intercept forms with data-confirm
            const modal = document.getElementById('confirm-modal');
            if (!modal) return;
            const form = document.getElementById('confirm-modal-form');
            const titleEl = document.getElementById('confirm-modal-title');
            const msgEl = document.getElementById('confirm-modal-message');
            let pendingForm = null;

            function openModal(f, title, message) {
                pendingForm = f;
                titleEl.textContent = title || 'Yakin akan menghapus?';
                msgEl.textContent = message || 'Data yang dihapus tidak dapat dikembalikan.';
                modal.classList.remove('hidden');
                modal.classList.add('flex');
                document.body.classList.add('overflow-hidden');
            }
            function closeModal() {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                if (!document.querySelector('.fixed.inset-0.flex:not(.hidden)')) {
                    document.body.classList.remove('overflow-hidden');
                }
                pendingForm = null;
            }
            modal.querySelectorAll('[data-confirm-cancel], [data-confirm-backdrop]').forEach(function (el) {
                el.addEventListener('click', closeModal);
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
            });
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                const f = pendingForm;
                if (f) {
                    f.dataset.confirmed = '1';
                    f.submit();
                }
                closeModal();
            });
            document.addEventListener('submit', function (e) {
                const f = e.target;
                if (!(f instanceof HTMLFormElement)) return;
                if (f.dataset.confirmed === '1') return;
                if (f.dataset.confirm === undefined) return;
                e.preventDefault();
                openModal(f, f.dataset.confirmTitle, f.dataset.confirmMessage || 'Data yang dihapus tidak dapat dikembalikan.');
            }, true);
        })();
    </script>

    @stack('scripts')
</body>
</html>
@endif
