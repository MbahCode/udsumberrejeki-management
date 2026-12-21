@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan operasional UD. Sumber Rejeki')

@section('actions')
    <form method="GET" action="{{ route('dashboard') }}" class="grid w-full grid-cols-2 items-center gap-2 sm:flex sm:w-auto" aria-label="Filter rentang dashboard">
        <label class="sr-only" for="tanggal_dari">Tanggal mulai</label>
        <input id="tanggal_dari" type="date" name="tanggal_dari" value="{{ $dari->toDateString() }}"
            class="min-w-0 rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-700 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 sm:w-36" />
        <span class="hidden text-slate-400 sm:inline" aria-hidden="true">–</span>
        <label class="sr-only" for="tanggal_sampai">Tanggal akhir</label>
        <input id="tanggal_sampai" type="date" name="tanggal_sampai" value="{{ $sampai->toDateString() }}"
            class="min-w-0 rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-medium text-slate-700 outline-none transition focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20 sm:w-36" />
        <button type="submit"
            class="col-span-2 inline-flex min-h-10 items-center justify-center gap-1.5 rounded-xl bg-gradient-to-r from-brand-500 via-teal-500 to-cyan-500 px-4 py-2 text-xs font-semibold text-white shadow-lg shadow-brand-500/20 transition hover:brightness-110 active:scale-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400 sm:col-auto">
            <x-icon name="calendar" class="h-4 w-4" />
            Terapkan
        </button>
    </form>
@endsection

@section('content')
    @php
        $rupiah = fn (float|int $nilai): string => \App\Helpers\NumberHelper::formatRupiah($nilai);
        $angka = fn (float|int $nilai): string => \App\Helpers\NumberHelper::formatNumber($nilai);

        $namaDepan = explode(' ', auth()->user()?->name ?? 'Partner')[0];
        $rentangLabel = $dari->isSameDay($sampai)
            ? $dari->translatedFormat('d F Y')
            : $dari->translatedFormat('d M Y') . ' – ' . $sampai->translatedFormat('d M Y');

        $maxSales = $salesChart->max('total') ?: 1;
        $maxCash = max($cashChart->max('masuk') ?: 0, $cashChart->max('keluar') ?: 0) ?: 1;
        $adaPenjualan = $salesChart->sum('total') > 0;
        $adaKas = ($cashChart->sum('masuk') + $cashChart->sum('keluar')) > 0;
        $mutasiPositif = $mutasiNeto >= 0;

        $kpis = [
            [
                'label' => 'Penjualan',
                'value' => $rupiah($penjualanRentang),
                'note' => $transaksiRentang . ' transaksi dalam rentang',
                'icon' => 'receipt',
                'tone' => 'teal',
                'href' => route('penjualan.index'),
            ],
            [
                'label' => 'Transaksi',
                'value' => $angka($transaksiRentang),
                'note' => 'Penjualan valid dalam rentang',
                'icon' => 'chart-bar',
                'tone' => 'sky',
                'href' => route('penjualan.index'),
            ],
            [
                'label' => 'Pelanggan Aktif',
                'value' => $angka($pelangganAktif),
                'note' => 'Pelanggan dengan transaksi valid',
                'icon' => 'users',
                'tone' => 'violet',
                'href' => route('master.customer.index'),
            ],
            [
                'label' => 'Stok Krosok Saat Ini',
                'value' => $angka($stokKrosok) . ' kg',
                'note' => 'Snapshot stok terkini',
                'icon' => 'archive',
                'tone' => 'gold',
                'href' => route('krosok.stok.index'),
            ],
            [
                'label' => 'Mutasi Stok Neto',
                'value' => ($mutasiPositif ? '+' : '-') . $angka(abs($mutasiNeto)) . ' kg',
                'note' => 'Masuk ' . $angka($mutasiMasuk) . ' kg · Keluar ' . $angka($mutasiKeluar) . ' kg',
                'icon' => 'cube',
                'tone' => $mutasiPositif ? 'emerald' : 'rose',
                'href' => route('krosok.stok.index'),
            ],
        ];
    @endphp

    <section class="glass-panel relative mb-5 overflow-hidden rounded-3xl p-5 sm:p-7" aria-labelledby="sapaan-dashboard">
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full border border-brand-200/70"></div>
        <div class="pointer-events-none absolute -bottom-28 right-16 h-72 w-72 rounded-full bg-teal-200/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -left-16 bottom-0 h-52 w-52 rounded-full bg-gold-200/50 blur-3xl"></div>
        <div class="absolute inset-x-6 top-0 h-px bg-gradient-to-r from-transparent via-brand-400/60 to-transparent"></div>

        <div class="relative flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
            <div class="min-w-0">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-3 py-1 text-[11px] font-semibold text-brand-700 ring-1 ring-brand-100">
                    <x-icon name="calendar" class="h-3.5 w-3.5" />
                    {{ $rentangLabel }}
                </span>
                <h2 id="sapaan-dashboard" class="mt-3 text-xl font-bold leading-tight tracking-tight text-slate-900 sm:text-3xl">Halo, {{ $namaDepan }}!</h2>
                <p class="mt-1.5 max-w-lg text-sm leading-relaxed text-slate-600">Berikut ringkasan operasional UD. Sumber Rejeki untuk rentang yang dipilih.</p>
            </div>

            <div class="shrink-0 rounded-2xl border border-slate-200 bg-white/85 p-4 shadow-sm backdrop-blur sm:min-w-64">
                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500">Penjualan rentang ini</p>
                <p class="mt-1.5 break-words text-2xl font-bold leading-tight tabular-nums text-slate-900 sm:text-3xl">{{ $rupiah($penjualanRentang) }}</p>
                <p class="mt-1.5 text-[11px] font-medium text-slate-500">{{ $transaksiRentang }} transaksi · {{ $pelangganAktif }} pelanggan aktif</p>
            </div>
        </div>
    </section>

    <section class="mb-5" aria-labelledby="ringkasan-utama">
        <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
            <h2 id="ringkasan-utama" class="text-sm font-bold text-slate-800 sm:text-base">Ringkasan Utama</h2>
            <span class="rounded-full border border-gold-200 bg-gold-100 px-3 py-1 text-[11px] font-semibold text-gold-700">Rentang aktif</span>
        </div>
        <div class="grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-5">
            @foreach ($kpis as $card)
                <x-dashboard.metric-card :label="$card['label']" :value="$card['value']" :note="$card['note']" :icon="$card['icon']" :tone="$card['tone']" :href="$card['href']" />
            @endforeach
        </div>
    </section>

    <section class="mb-5 grid grid-cols-2 gap-3 sm:grid-cols-4" aria-label="Kondisi keuangan">
        <div class="glass-panel-soft rounded-2xl p-3.5">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Saldo Kas</p>
            <p class="mt-1.5 break-words text-sm font-bold tabular-nums text-slate-900 sm:text-base">{{ $rupiah($saldoKas) }}</p>
        </div>
        <div class="glass-panel-soft rounded-2xl p-3.5">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Saldo Bank</p>
            <p class="mt-1.5 break-words text-sm font-bold tabular-nums text-slate-900 sm:text-base">{{ $rupiah($saldoBank) }}</p>
        </div>
        <div class="glass-panel-soft rounded-2xl p-3.5">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Total Piutang</p>
            <p class="mt-1.5 break-words text-sm font-bold tabular-nums text-gold-700 sm:text-base">{{ $rupiah($totalPiutang) }}</p>
        </div>
        <div class="glass-panel-soft rounded-2xl p-3.5">
            <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500">Total Hutang</p>
            <p class="mt-1.5 break-words text-sm font-bold tabular-nums text-rose-700 sm:text-base">{{ $rupiah($totalHutang) }}</p>
        </div>
    </section>

    <section class="glass-panel mb-5 rounded-3xl p-4 sm:p-5" aria-labelledby="tren-7-hari">
        <div class="mb-5 flex flex-wrap items-start justify-between gap-3">
            <div class="min-w-0">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-100 text-teal-700 ring-1 ring-teal-200">
                        <x-icon name="trending-up" class="h-5 w-5" />
                    </span>
                    <div class="min-w-0">
                        <h2 id="tren-7-hari" class="text-sm font-bold text-slate-800 sm:text-base">Tren 7 Hari</h2>
                        <p class="text-[11px] leading-snug text-slate-500 sm:text-xs">7 hari hingga {{ $sampai->format('d/m/Y') }}; KPI di atas memakai rentang {{ $dari->format('d/m/Y') }}–{{ $sampai->format('d/m/Y') }}.</p>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-3 text-xs font-medium text-slate-500">
                <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-teal-500"></span> Penjualan</span>
                <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-emerald-500"></span> Kas masuk</span>
                <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-rose-500"></span> Kas keluar</span>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <div>
                <h3 class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Penjualan harian</h3>
                @if (! $adaPenjualan)
                    <p class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">Belum ada penjualan dalam 7 hari terakhir.</p>
                @else
                    <div class="flex h-40 items-end gap-2 sm:gap-3">
                        @foreach ($salesChart as $point)
                            @php $height = max((int) round(($point['total'] / $maxSales) * 128), 4); @endphp
                            <div class="group flex flex-1 flex-col items-center justify-end gap-2">
                                <span class="whitespace-nowrap text-[10px] font-semibold tabular-nums text-teal-700 opacity-0 transition group-hover:opacity-100">{{ $rupiah($point['total']) }}</span>
                                <div class="w-full rounded-t-lg bg-gradient-to-t from-teal-500 via-cyan-400 to-indigo-400 transition group-hover:from-teal-400" style="height: {{ $height }}px" title="{{ $point['tanggal'] }}: {{ $rupiah($point['total']) }}"></div>
                                <span class="text-[10px] font-semibold text-slate-500">{{ $point['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <h3 class="mb-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Kas non-penjualan harian</h3>
                @if (! $adaKas)
                    <p class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center text-sm text-slate-500">Belum ada transaksi kas dalam 7 hari terakhir.</p>
                @else
                    <div class="flex h-40 items-end gap-2 sm:gap-3">
                        @foreach ($cashChart as $point)
                            @php
                                $hMasuk = max((int) round(($point['masuk'] / $maxCash) * 128), 2);
                                $hKeluar = max((int) round(($point['keluar'] / $maxCash) * 128), 2);
                            @endphp
                            <div class="flex flex-1 flex-col items-center justify-end gap-2">
                                <div class="flex h-32 w-full items-end justify-center gap-1">
                                    <div class="w-1/2 rounded-t-md bg-gradient-to-t from-emerald-500 to-teal-300" style="height: {{ $hMasuk }}px" title="Masuk {{ $point['tanggal'] }}: {{ $rupiah($point['masuk']) }}"></div>
                                    <div class="w-1/2 rounded-t-md bg-gradient-to-t from-rose-500 to-pink-300" style="height: {{ $hKeluar }}px" title="Keluar {{ $point['tanggal'] }}: {{ $rupiah($point['keluar']) }}"></div>
                                </div>
                                <span class="text-[10px] font-semibold text-slate-500">{{ $point['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    <div class="grid gap-5 lg:grid-cols-3">
        <section class="glass-panel rounded-3xl p-4 sm:p-5 lg:col-span-2" aria-labelledby="transaksi-rentang">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <div class="flex min-w-0 items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-100 text-teal-700 ring-1 ring-teal-200">
                        <x-icon name="receipt" class="h-5 w-5" />
                    </span>
                    <div class="min-w-0">
                        <h2 id="transaksi-rentang" class="truncate text-sm font-bold text-slate-800 sm:text-base">Transaksi Dalam Rentang</h2>
                        <p class="truncate text-[11px] text-slate-500">6 transaksi terakhir pada rentang ini</p>
                    </div>
                </div>
                <a href="{{ route('penjualan.index') }}" class="shrink-0 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-brand-600 transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400">Lihat semua</a>
            </div>

            @forelse ($transaksiRentangList as $sale)
                @php
                    $statusStyle = match ($sale->status_bayar) {
                        'lunas' => ['label' => 'Lunas', 'class' => 'bg-emerald-100 text-emerald-700 ring-emerald-200'],
                        'sebagian' => ['label' => 'Sebagian', 'class' => 'bg-gold-100 text-gold-700 ring-gold-200'],
                        default => ['label' => 'Belum lunas', 'class' => 'bg-rose-100 text-rose-700 ring-rose-200'],
                    };
                @endphp
                <a href="{{ route('penjualan.show', $sale) }}" data-detail-open aria-haspopup="dialog"
                    class="mb-2 flex items-center gap-3 rounded-xl border border-slate-200/80 bg-white p-3 transition hover:border-brand-300 hover:shadow-md active:scale-[0.99] focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-teal-100 text-teal-700">
                        <x-icon name="receipt" class="h-5 w-5" />
                    </span>
                    <span class="min-w-0 flex-1">
                        <span class="block truncate text-sm font-semibold text-slate-900">{{ $sale->kode_invoice }}</span>
                        <span class="block truncate text-xs text-slate-500">{{ $sale->customer?->nama ?? 'Pembeli umum' }} · {{ $sale->tanggal?->format('d/m/Y') ?? '-' }}</span>
                    </span>
                    <span class="shrink-0 text-right">
                        <span class="block whitespace-nowrap text-sm font-bold tabular-nums text-slate-900">{{ $rupiah($sale->total) }}</span>
                        <span class="mt-1 inline-flex rounded-full px-2 py-0.5 text-[10px] font-semibold ring-1 {{ $statusStyle['class'] }}">{{ $statusStyle['label'] }}</span>
                    </span>
                </a>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-8 text-center">
                    <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-teal-100 text-teal-700 ring-1 ring-teal-200">
                        <x-icon name="receipt" class="h-5 w-5" />
                    </span>
                    <p class="mt-3 text-sm font-semibold text-slate-800">Belum ada transaksi pada rentang ini</p>
                    <p class="mt-1 text-xs text-slate-500">Ubah rentang atau catat penjualan baru.</p>
                    <a href="{{ route('penjualan.index') }}" class="mt-3 inline-flex min-h-10 items-center gap-1.5 rounded-xl bg-gradient-to-r from-teal-500 to-cyan-500 px-4 py-2 text-xs font-semibold text-white transition hover:brightness-110 active:scale-95">
                        <x-icon name="plus" class="h-4 w-4" />
                        Tambah Penjualan
                    </a>
                </div>
            @endforelse
        </section>

        <div class="space-y-5">
            <section class="glass-panel rounded-3xl p-4 sm:p-5" aria-labelledby="produk-terlaris">
                <div class="mb-4 flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gold-100 text-gold-700 ring-1 ring-gold-200">
                        <x-icon name="cube" class="h-5 w-5" />
                    </span>
                    <div class="min-w-0">
                        <h2 id="produk-terlaris" class="truncate text-sm font-bold text-slate-800 sm:text-base">Produk Terlaris</h2>
                        <p class="truncate text-[11px] text-slate-500">Terlaris dalam rentang dipilih</p>
                    </div>
                </div>

                @forelse ($produkTerlaris as $produk)
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 py-2.5 last:border-0">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $produk->nama }}</p>
                            <p class="mt-0.5 text-[11px] text-slate-500">{{ $angka($produk->qty) }} {{ $produk->satuan ?? 'pcs' }} · {{ $rupiah($produk->omzet) }}</p>
                        </div>
                        <span class="shrink-0 rounded-full bg-gold-100 px-2 py-1 text-[11px] font-semibold tabular-nums text-gold-700 ring-1 ring-gold-200">#{{ $loop->iteration }}</span>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-slate-500">Belum ada penjualan produk pada rentang ini.</p>
                @endforelse
            </section>

            <section class="glass-panel rounded-3xl p-4 sm:p-5" aria-labelledby="kas-non-penjualan">
                <div class="mb-3 flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700 ring-1 ring-emerald-200">
                        <x-icon name="banknotes" class="h-5 w-5" />
                    </span>
                    <div class="min-w-0">
                        <h2 id="kas-non-penjualan" class="truncate text-sm font-bold text-slate-800 sm:text-base">Kas Non-Penjualan per Kategori</h2>
                        <p class="truncate text-[11px] text-slate-500">Kas masuk selain penjualan</p>
                    </div>
                </div>

                <p class="mb-3 rounded-xl border border-slate-200/80 bg-slate-50 px-3 py-2 text-[11px] leading-snug text-slate-500">
                    Penjualan tunai, transfer penjualan, dan pelunasan piutang tidak dimasukkan. Total kas keluar pada rentang ini: <span class="font-semibold text-rose-700">{{ $rupiah($kasKeluarRentang) }}</span>.
                </p>

                @forelse ($kasNonPenjualanPerKategori as $kategori)
                    <div class="flex items-center justify-between gap-3 border-b border-slate-100 py-2.5 last:border-0">
                        <p class="truncate text-sm text-slate-900">{{ $kategori['label'] }}</p>
                        <p class="shrink-0 whitespace-nowrap text-sm font-bold tabular-nums text-emerald-700">{{ $rupiah($kategori['total']) }}</p>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-slate-500">Belum ada kas non-penjualan pada rentang ini.</p>
                @endforelse

                @if (! $kasNonPenjualanPerKategori->isEmpty())
                    <div class="mt-3 flex items-center justify-between gap-3 rounded-xl border border-gold-200 bg-gold-100/70 px-3 py-2">
                        <span class="text-xs font-semibold text-gold-700">Total kas non-penjualan</span>
                        <span class="whitespace-nowrap text-sm font-bold tabular-nums text-gold-700">{{ $rupiah($kasMasukNonPenjualanRentang) }}</span>
                    </div>
                @endif
            </section>
        </div>
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-2">
        <section class="glass-panel rounded-3xl p-4 sm:p-5" aria-labelledby="perlu-ditagih">
            <div class="mb-3 flex items-center gap-3">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-rose-100 text-rose-700 ring-1 ring-rose-200">
                    <x-icon name="clock" class="h-5 w-5" />
                </span>
                <div class="min-w-0">
                    <h2 id="perlu-ditagih" class="truncate text-sm font-bold text-slate-800 sm:text-base">Perlu Ditagih</h2>
                    <p class="truncate text-[11px] text-slate-500">Piutang jatuh tempo 7 hari ke depan</p>
                </div>
            </div>

            @if ($piutangJatuhTempo->isEmpty())
                <div class="rounded-2xl border border-dashed border-slate-200 bg-slate-50 px-4 py-6 text-center">
                    <p class="text-sm font-semibold text-slate-800">Tidak ada piutang yang perlu ditagih.</p>
                </div>
            @else
                <ul class="space-y-2">
                    @foreach ($piutangJatuhTempo as $piutang)
                        <li class="rounded-xl border border-slate-200/80 bg-white p-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $piutang->customer?->nama ?? '-' }}</p>
                                    <p class="mt-0.5 truncate text-[11px] text-slate-500">{{ $piutang->sale?->kode_invoice ?? '-' }}</p>
                                </div>
                                <p class="shrink-0 whitespace-nowrap text-sm font-bold tabular-nums text-rose-700">{{ $rupiah($piutang->sisa) }}</p>
                            </div>
                            <div class="mt-2">
                                @if ($piutang->jatuh_tempo && $piutang->jatuh_tempo->isPast())
                                    <span class="inline-flex rounded-full bg-rose-100 px-2 py-0.5 text-[10px] font-semibold text-rose-700 ring-1 ring-rose-200">Lewat tempo</span>
                                @else
                                    <span class="inline-flex rounded-full bg-gold-100 px-2 py-0.5 text-[10px] font-semibold text-gold-700 ring-1 ring-gold-200">{{ $piutang->jatuh_tempo?->format('d/m/Y') ?? '-' }}</span>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if (! $piutangJatuhTempo->isEmpty())
                <a href="{{ route('utang-piutang.index') }}" class="mt-3 inline-flex min-h-10 items-center text-xs font-semibold text-brand-600 hover:text-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400">Kelola utang &amp; piutang</a>
            @endif
        </section>

        <section class="glass-panel rounded-3xl p-4 sm:p-5" aria-labelledby="produksi-terbaru">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-indigo-100 text-indigo-700 ring-1 ring-indigo-200">
                        <x-icon name="cog" class="h-5 w-5" />
                    </span>
                    <h2 id="produksi-terbaru" class="truncate text-sm font-bold text-slate-800 sm:text-base">Produksi Terbaru</h2>
                </div>
                <a href="{{ route('krosok.produksi.index') }}" class="shrink-0 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-brand-600 transition hover:bg-brand-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400">Lihat semua</a>
            </div>

            @forelse ($recentProductions as $production)
                <div class="flex items-center justify-between gap-3 border-b border-slate-100 py-2.5 last:border-0">
                    <div class="min-w-0">
                        <a href="{{ route('krosok.produksi.show', $production) }}" data-detail-open aria-haspopup="dialog" class="block truncate text-sm font-semibold text-slate-900 hover:text-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400">{{ $production->kode_batch }}</a>
                        <p class="truncate text-[11px] text-slate-500">{{ $production->tanggal_produksi?->format('d/m/Y') ?? '-' }}</p>
                    </div>
                    <span class="shrink-0 rounded-full bg-teal-100 px-2 py-1 text-[11px] font-semibold tabular-nums text-teal-700 ring-1 ring-teal-200">{{ $angka($production->total_kg_pakai ?? 0) }} kg</span>
                </div>
            @empty
                <p class="py-6 text-center text-sm text-slate-500">Belum ada data produksi.</p>
            @endforelse
        </section>
    </div>
@endsection
