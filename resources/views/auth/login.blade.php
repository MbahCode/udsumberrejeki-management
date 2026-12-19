<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - UD. Sumber Rejeki</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-100 via-sky-50 to-violet-100 text-slate-700 antialiased">
    <div class="flex min-h-screen items-center justify-center p-4 sm:p-6">
        <div class="w-full max-w-5xl overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl shadow-slate-900/5">
            <div class="flex flex-col lg:grid lg:grid-cols-2">

                {{-- Form panel --}}
                <div class="order-1 p-8 sm:p-10 lg:p-12">
                    <div class="mb-8 flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-brand-500 via-teal-400 to-amber-400 text-white shadow-lg shadow-brand-500/30">
                            <x-icon name="droplet" class="h-6 w-6" />
                        </span>
                        <div class="leading-tight">
                            <p class="text-sm font-semibold tracking-wide text-slate-800">UD. SUMBER REJEKI</p>
                            <p class="text-[11px] text-slate-400">Manajemen Garam</p>
                        </div>
                    </div>

                    <h1 class="text-2xl font-semibold tracking-tight text-slate-800">Selamat datang kembali</h1>
                    <p class="mt-1 text-sm text-slate-500">Masuk untuk mengelola operasional usaha Anda.</p>

                    @if ($errors->any())
                        <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                            <ul class="list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('login') }}" method="POST" class="mt-8 space-y-5">
                        @csrf

                        <div>
                            <label for="username" class="mb-1.5 block text-sm font-medium text-slate-700">Username</label>
                            <input type="text" name="username" id="username" value="{{ old('username') }}" required autofocus
                                autocomplete="username"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                        </div>

                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                            <input type="password" name="password" id="password" required autocomplete="current-password"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                        </div>

                        <label class="flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="remember" value="1"
                                class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500">
                            Ingat saya
                        </label>

                        <button type="submit"
                            class="w-full rounded-xl bg-gradient-to-r from-brand-500 via-teal-500 to-cyan-500 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-brand-500/25 transition hover:brightness-110 active:scale-[0.99] focus:outline-none focus:ring-2 focus:ring-brand-500/40">
                            Masuk
                        </button>
                    </form>
                </div>

                {{-- Decorative panel --}}
                <div class="relative order-2 hidden overflow-hidden bg-gradient-to-br from-brand-50 via-teal-50 to-gold-50 p-10 lg:flex lg:flex-col lg:justify-center">
                    {{-- geometric accents --}}
                    <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full border border-brand-200/70"></div>
                    <div class="pointer-events-none absolute -right-6 top-24 h-32 w-32 rounded-2xl bg-brand-500/10"></div>
                    <div class="pointer-events-none absolute -bottom-20 -left-10 h-64 w-64 rounded-full bg-teal-400/10"></div>
                    <div class="pointer-events-none absolute bottom-16 right-12 h-20 w-20 rotate-12 rounded-xl border border-brand-300/70"></div>

                    <div class="relative">
                        <span class="inline-flex items-center gap-2 rounded-full bg-white/80 px-3 py-1 text-xs font-semibold text-brand-700 ring-1 ring-brand-100">
                            <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                            Sistem Terintegrasi
                        </span>

                        <h2 class="mt-6 text-3xl font-bold leading-tight text-slate-900">Kelola Usaha Lebih Mudah!</h2>
                        <p class="mt-4 text-sm leading-relaxed text-slate-600">
                            Pantau stok garam, produksi, penjualan, dan keuangan UD. Sumber Rejeki dalam satu sistem
                            yang praktis dan terintegrasi.
                        </p>

                        <ul class="mt-8 space-y-4">
                            @foreach ([
                                'Stok garam lebih terkontrol.',
                                'Keuangan lebih tertata.',
                                'Utang dan piutang lebih mudah dipantau.',
                            ] as $benefit)
                                <li class="flex items-start gap-3">
                                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-white text-brand-600 ring-1 ring-brand-100">
                                        <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                    </span>
                                    <span class="text-sm text-slate-600">{{ $benefit }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
