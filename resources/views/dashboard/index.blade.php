@extends('layouts.app')

@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan operasional UD. Sumber Rejeki')

@section('content')
    @php
        $cards = [
            [
                'label' => 'Stok Krosok',
                'value' => number_format($stokKrosok, 0, ',', '.') . ' kg',
                'note' => 'Bahan baku tersedia',
                'icon' => 'archive',
                'tone' => 'teal',
                'href' => route('krosok.stok.index'),
            ],
            [
                'label' => 'Stok Kotak',
                'value' => number_format($stokKotak, 0, ',', '.') . ' ' . ($kotak->satuan ?? 'pcs'),
                'note' => 'Garam kotak siap jual',
                'icon' => 'cube',
                'tone' => 'blue',
                'href' => route('krosok.stok.index'),
            ],
            [
                'label' => 'Stok Halus',
                'value' => number_format($stokHalus, 0, ',', '.') . ' ' . ($halus->satuan ?? 'ball'),
                'note' => 'Garam halus siap jual',
                'icon' => 'droplet',
                'tone' => 'purple',
                'href' => route('krosok.stok.index'),
            ],
            [
                'label' => 'Penjualan Hari Ini',
                'value' => 'Rp ' . number_format($penjualanHariIni, 0, ',', '.'),
                'note' => now()->translatedFormat('d M Y'),
                'icon' => 'receipt',
                'tone' => 'green',
                'href' => route('penjualan.index'),
            ],
            [
                'label' => 'Saldo Kas',
                'value' => 'Rp ' . number_format($saldoKas, 0, ',', '.'),
                'note' => 'Uang tunai di tangan',
                'icon' => 'banknotes',
                'tone' => 'green',
                'href' => route('keuangan.kas.index'),
            ],
            [
                'label' => 'Saldo Bank',
                'value' => 'Rp ' . number_format($saldoBank, 0, ',', '.'),
                'note' => 'Rekening perusahaan',
                'icon' => 'wallet',
                'tone' => 'slate',
                'href' => route('keuangan.kas.index'),
            ],
            [
                'label' => 'Total Piutang',
                'value' => 'Rp ' . number_format($totalPiutang, 0, ',', '.'),
                'note' => 'Belum dibayar pembeli',
                'icon' => 'arrow-down',
                'tone' => 'amber',
                'href' => route('utang-piutang.index'),
            ],
            [
                'label' => 'Total Hutang',
                'value' => 'Rp ' . number_format($totalHutang, 0, ',', '.'),
                'note' => 'Ke petani / supplier',
                'icon' => 'arrow-up',
                'tone' => 'red',
                'href' => route('utang-piutang.index'),
            ],
        ];

        $tones = [
            'teal' => ['bg' => 'bg-brand-50', 'fg' => 'text-brand-600'],
            'blue' => ['bg' => 'bg-sky-50', 'fg' => 'text-sky-600'],
            'purple' => ['bg' => 'bg-purple-50', 'fg' => 'text-purple-600'],
            'green' => ['bg' => 'bg-green-50', 'fg' => 'text-green-600'],
            'amber' => ['bg' => 'bg-amber-50', 'fg' => 'text-amber-600'],
            'red' => ['bg' => 'bg-red-50', 'fg' => 'text-red-600'],
            'slate' => ['bg' => 'bg-slate-100', 'fg' => 'text-slate-600'],
        ];

        $maxSales = $salesChart->max('total') ?: 1;
        $maxCash = max($cashChart->max('masuk') ?: 0, $cashChart->max('keluar') ?: 0) ?: 1;
        $arusKas = $uangMasukBulanIni - $uangKeluarBulanIni;
        $adaPenjualan = $salesChart->sum('total') > 0;
        $adaKas = ($cashChart->sum('masuk') + $cashChart->sum('keluar')) > 0;

        $quickActions = [
            ['label' => 'Tambah Panen', 'icon' => 'plus', 'href' => route('krosok.panen.create')],
            ['label' => 'Tambah Produksi', 'icon' => 'plus', 'href' => route('krosok.produksi.create')],
            ['label' => 'Tambah Penjualan', 'icon' => 'receipt', 'href' => route('penjualan.create')],
            ['label' => 'Catat Kas', 'icon' => 'banknotes', 'href' => route('keuangan.kas.index').'#catat-transaksi'],
        ];
    @endphp

    {{-- Quick actions --}}
    <div class="mb-6 flex flex-wrap gap-3">
        @foreach ($quickActions as $action)
            <a href="{{ $action['href'] }}"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 shadow-sm transition hover:-translate-y-0.5 hover:border-brand-300 hover:text-brand-700 hover:shadow-md">
                <x-icon :name="$action['icon']" class="h-4 w-4" />
                <span>{{ $action['label'] }}</span>
            </a>
        @endforeach
    </div>

    {{-- Summary cards --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($cards as $card)
            @php $tone = $tones[$card['tone']]; @endphp
            <a href="{{ $card['href'] }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">{{ $card['label'] }}</p>
                        <p class="mt-2 truncate text-xl font-bold text-slate-800">{{ $card['value'] }}</p>
                        <p class="mt-1 text-xs text-slate-400">{{ $card['note'] }}</p>
                    </div>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $tone['bg'] }} {{ $tone['fg'] }}">
                        <x-icon :name="$card['icon']" class="h-5 w-5" />
                    </span>
                </div>
            </a>
        @endforeach
    </div>

    {{-- Arus kas bulan ini --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Uang Masuk (Bulan Ini)</p>
                <x-icon name="trending-up" class="h-4 w-4 text-green-600" />
            </div>
            <p class="mt-2 text-xl font-bold text-green-600">Rp {{ number_format($uangMasukBulanIni, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Uang Keluar (Bulan Ini)</p>
                <x-icon name="trending-down" class="h-4 w-4 text-red-600" />
            </div>
            <p class="mt-2 text-xl font-bold text-red-600">Rp {{ number_format($uangKeluarBulanIni, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Arus Kas Bersih</p>
                <x-icon name="banknotes" class="h-4 w-4 {{ $arusKas >= 0 ? 'text-brand-600' : 'text-red-600' }}" />
            </div>
            <p class="mt-2 text-xl font-bold {{ $arusKas >= 0 ? 'text-brand-700' : 'text-red-600' }}">Rp {{ number_format($arusKas, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Left column --}}
        <div class="space-y-6 lg:col-span-2">
            {{-- Sales chart --}}
            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <div>
                        <h3 class="text-base font-semibold text-slate-800">Penjualan 7 Hari Terakhir</h3>
                        <p class="text-xs text-slate-400">Nilai penjualan harian</p>
                    </div>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-600">
                        <x-icon name="chart-bar" class="h-5 w-5" />
                    </span>
                </div>
                <div class="px-5 py-6">
                    @if (! $adaPenjualan)
                        <p class="py-8 text-center text-sm text-slate-400">Belum ada penjualan dalam 7 hari terakhir.</p>
                    @else
                        <div class="flex h-40 items-end gap-2 sm:gap-3">
                            @foreach ($salesChart as $point)
                                @php $height = max((int) round(($point['total'] / $maxSales) * 128), 4); @endphp
                                <div class="group flex flex-1 flex-col items-center justify-end gap-2">
                                    <span class="whitespace-nowrap text-[10px] font-medium text-brand-700 opacity-0 transition group-hover:opacity-100">
                                        Rp {{ number_format($point['total'], 0, ',', '.') }}
                                    </span>
                                    <div class="w-full rounded-t-md bg-brand-500/80 transition group-hover:bg-brand-600"
                                        style="height: {{ $height }}px" title="{{ $point['tanggal'] }}: Rp {{ number_format($point['total'], 0, ',', '.') }}"></div>
                                    <span class="text-[10px] font-medium text-slate-400">{{ $point['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Cash flow chart --}}
            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <div>
                        <h3 class="text-base font-semibold text-slate-800">Arus Kas 7 Hari Terakhir</h3>
                        <p class="text-xs text-slate-400">Uang masuk vs keluar</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs text-slate-500">
                        <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-green-500"></span> Masuk</span>
                        <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-red-400"></span> Keluar</span>
                    </div>
                </div>
                <div class="px-5 py-6">
                    @if (! $adaKas)
                        <p class="py-8 text-center text-sm text-slate-400">Belum ada transaksi kas dalam 7 hari terakhir.</p>
                    @else
                        <div class="flex h-40 items-end gap-2 sm:gap-3">
                            @foreach ($cashChart as $point)
                                @php
                                    $hMasuk = max((int) round(($point['masuk'] / $maxCash) * 128), 2);
                                    $hKeluar = max((int) round(($point['keluar'] / $maxCash) * 128), 2);
                                @endphp
                                <div class="flex flex-1 flex-col items-center justify-end gap-2">
                                    <div class="flex h-32 w-full items-end justify-center gap-0.5">
                                        <div class="w-1/2 rounded-t-sm bg-green-500/80" style="height: {{ $hMasuk }}px" title="Masuk {{ $point['tanggal'] }}: Rp {{ number_format($point['masuk'], 0, ',', '.') }}"></div>
                                        <div class="w-1/2 rounded-t-sm bg-red-400/80" style="height: {{ $hKeluar }}px" title="Keluar {{ $point['tanggal'] }}: Rp {{ number_format($point['keluar'], 0, ',', '.') }}"></div>
                                    </div>
                                    <span class="text-[10px] font-medium text-slate-400">{{ $point['label'] }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            {{-- Recent sales --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <div>
                        <h3 class="text-base font-semibold text-slate-800">Penjualan Terbaru</h3>
                        <p class="text-xs text-slate-400">6 transaksi terakhir</p>
                    </div>
                    <a href="{{ route('penjualan.index') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700">Lihat semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr>
                                <th class="px-5 py-3 text-left">Invoice</th>
                                <th class="px-5 py-3 text-left">Pembeli</th>
                                <th class="px-5 py-3 text-right">Total</th>
                                <th class="px-5 py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentSales as $sale)
                                <tr class="hover:bg-slate-50">
                                    <td class="whitespace-nowrap px-5 py-3">
                                        <a href="{{ route('penjualan.show', $sale) }}" class="font-medium text-slate-800 hover:text-brand-700">{{ $sale->kode_invoice }}</a>
                                        <p class="text-xs text-slate-400">{{ $sale->tanggal?->format('d/m/Y') }}</p>
                                    </td>
                                    <td class="px-5 py-3 text-slate-700">{{ $sale->customer?->nama ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-5 py-3 text-center">
                                        @if ($sale->status_bayar === 'lunas')
                                            <span class="rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700">Lunas</span>
                                        @elseif ($sale->status_bayar === 'sebagian')
                                            <span class="rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-700">Sebagian</span>
                                        @else
                                            <span class="rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">Belum Lunas</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-10 text-center text-slate-400">Belum ada penjualan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Right column --}}
        <div class="space-y-6 lg:col-span-1">
            <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <div>
                        <h3 class="text-base font-semibold text-slate-800">Piutang Jatuh Tempo</h3>
                        <p class="text-xs text-slate-400">7 hari ke depan</p>
                    </div>
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                        <x-icon name="arrow-down" class="h-5 w-5" />
                    </span>
                </div>

                @if ($piutangJatuhTempo->isEmpty())
                    <p class="px-5 py-10 text-center text-sm text-slate-400">Tidak ada piutang yang perlu ditagih.</p>
                @else
                    <div class="divide-y divide-slate-100">
                        @foreach ($piutangJatuhTempo as $piutang)
                            <div class="px-5 py-3">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="truncate text-sm font-medium text-slate-800">{{ $piutang->customer?->nama ?? '-' }}</p>
                                    <span class="shrink-0 text-sm font-semibold text-slate-800">Rp {{ number_format($piutang->sisa, 0, ',', '.') }}</span>
                                </div>
                                <div class="mt-1 flex items-center justify-between gap-2">
                                    <span class="truncate text-xs text-slate-400">{{ $piutang->sale?->kode_invoice ?? '-' }}</span>
                                    @if ($piutang->jatuh_tempo && $piutang->jatuh_tempo->isPast())
                                        <span class="shrink-0 rounded-md bg-red-50 px-2 py-0.5 text-[11px] font-medium text-red-600">Lewat tempo</span>
                                    @else
                                        <span class="shrink-0 rounded-md bg-amber-50 px-2 py-0.5 text-[11px] font-medium text-amber-600">
                                            {{ $piutang->jatuh_tempo?->format('d M') ?? '-' }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="border-t border-slate-100 px-5 py-3">
                        <a href="{{ route('utang-piutang.index') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700">Kelola utang &amp; piutang</a>
                    </div>
                @endif
            </div>

            {{-- Recent productions --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <div>
                        <h3 class="text-base font-semibold text-slate-800">Produksi Terbaru</h3>
                        <p class="text-xs text-slate-400">5 batch terakhir</p>
                    </div>
                    <a href="{{ route('krosok.produksi.index') }}" class="text-sm font-medium text-brand-600 hover:text-brand-700">Lihat semua</a>
                </div>
                <div class="divide-y divide-slate-100">
                    @forelse ($recentProductions as $production)
                        <div class="px-5 py-3">
                            <div class="flex items-center justify-between gap-3">
                                <a href="{{ route('krosok.produksi.show', $production) }}" class="truncate text-sm font-medium text-slate-800 hover:text-brand-700">{{ $production->kode_batch }}</a>
                                <span class="shrink-0 text-xs text-slate-400">{{ $production->tanggal_produksi?->format('d/m/Y') ?? '-' }}</span>
                            </div>
                            <div class="mt-1 flex items-center justify-between gap-3">
                                <span class="truncate text-xs text-slate-400">{{ $production->keterangan ?: '-' }}</span>
                                <span class="shrink-0 text-xs font-medium text-slate-500">{{ number_format($production->total_kg_pakai ?? 0, 0, ',', '.') }} kg bahan</span>
                            </div>
                        </div>
                    @empty
                        <p class="px-5 py-10 text-center text-sm text-slate-400">Belum ada data produksi.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
