@extends('layouts.app')

@section('title', 'Rekapan Keseluruhan & Garam')
@section('subtitle', 'Ringkasan keuangan, stok garam, dan aktivitas usaha')

@section('content')
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('laporan.rekapan') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="tanggal_dari" class="mb-1 block text-xs font-medium text-slate-500">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" id="tanggal_dari" value="{{ $dari }}"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>
            <div>
                <label for="tanggal_sampai" class="mb-1 block text-xs font-medium text-slate-500">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" id="tanggal_sampai" value="{{ $sampai }}"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
            </div>
            <button type="submit" class="inline-flex min-h-10 items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400">Terapkan</button>
            <a href="{{ route('laporan.rekapan.export', ['tanggal_dari' => $dari, 'tanggal_sampai' => $sampai]) }}"
                class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-400">
                <x-icon name="table" class="h-4 w-4" /><span>Excel</span>
            </a>
            <a href="{{ route('laporan.rekapan.pdf', ['tanggal_dari' => $dari, 'tanggal_sampai' => $sampai]) }}" data-pdf-preview data-pdf-title="Pratinjau Rekapan Keseluruhan & Garam"
                class="inline-flex min-h-10 items-center gap-2 rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white hover:bg-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-400">
                <x-icon name="document" class="h-4 w-4" /><span>PDF</span>
            </a>
        </form>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <button type="button" data-modal-open="rekap-pemasukan" class="rounded-2xl border border-slate-200 bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-200 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pemasukan</p>
            <p class="mt-2 text-xl font-bold tabular-nums text-emerald-700">Rp {{ number_format($kasMasuk, 0, ',', '.') }}</p>
            <p class="mt-2 text-xs font-medium text-brand-600">Lihat detail</p>
        </button>
        <button type="button" data-modal-open="rekap-pengeluaran" class="rounded-2xl border border-slate-200 bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:border-rose-200 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pengeluaran</p>
            <p class="mt-2 text-xl font-bold tabular-nums text-rose-700">Rp {{ number_format($kasKeluar, 0, ',', '.') }}</p>
            <p class="mt-2 text-xs font-medium text-brand-600">Lihat detail</p>
        </button>
        <button type="button" data-modal-open="rekap-piutang" class="rounded-2xl border border-slate-200 bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:border-amber-200 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Piutang</p>
            <p class="mt-2 text-xl font-bold tabular-nums text-amber-700">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</p>
            <p class="mt-2 text-xs font-medium text-brand-600">Lihat detail</p>
        </button>
        <button type="button" data-modal-open="rekap-hutang" class="rounded-2xl border border-slate-200 bg-white p-5 text-left shadow-sm transition hover:-translate-y-0.5 hover:border-slate-300 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total Hutang</p>
            <p class="mt-2 text-xl font-bold tabular-nums text-slate-800">Rp {{ number_format($totalHutang, 0, ',', '.') }}</p>
            <p class="mt-2 text-xs font-medium text-brand-600">Lihat detail</p>
        </button>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-3 flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-semibold text-slate-800">Stok Garam</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Snapshot stok saat ini (bukan berdasarkan rentang tanggal)</p>
                </div>
                <button type="button" data-modal-open="rekap-stok" class="inline-flex min-h-9 items-center rounded-lg border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 hover:bg-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400">Detail</button>
            </div>
            <table class="w-full text-sm">
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="py-3 text-slate-600">Garam Krosok</td>
                        <td class="py-3 text-right font-semibold tabular-nums text-slate-900">{{ number_format($stokKrosok, 0, ',', '.') }} kg</td>
                    </tr>
                    <tr>
                        <td class="py-3 text-slate-600">{{ $kotakProduct->nama ?? 'Garam Kotak' }}</td>
                        <td class="py-3 text-right font-semibold tabular-nums text-slate-900">{{ number_format($stokKotak, 0, ',', '.') }} {{ $kotakProduct->satuan ?? 'pcs' }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 text-slate-600">{{ $halusProduct->nama ?? 'Garam Halus' }}</td>
                        <td class="py-3 text-right font-semibold tabular-nums text-slate-900">{{ number_format($stokHalus, 0, ',', '.') }} {{ $halusProduct->satuan ?? 'ball' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="mb-3 flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-base font-semibold text-slate-800">Aktivitas Periode</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</p>
                </div>
                <button type="button" data-modal-open="rekap-aktivitas" class="inline-flex min-h-9 items-center rounded-lg border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 hover:bg-brand-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400">Detail</button>
            </div>
            <table class="w-full text-sm">
                <tbody class="divide-y divide-slate-100">
                    <tr><td class="py-3 text-slate-600">Total Penjualan</td><td class="py-3 text-right font-semibold tabular-nums text-slate-900">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</td></tr>
                    <tr><td class="py-3 text-slate-600">Total Panen</td><td class="py-3 text-right font-semibold tabular-nums text-slate-900">{{ number_format($totalPanenKg, 0, ',', '.') }} kg</td></tr>
                    <tr><td class="py-3 text-slate-600">Total Produksi</td><td class="py-3 text-right font-semibold tabular-nums text-slate-900">{{ number_format($totalProduksiBatch, 0, ',', '.') }} batch</td></tr>
                    <tr><td class="py-3 font-semibold text-slate-700">Selisih Kas</td><td class="py-3 text-right font-semibold tabular-nums {{ $kasSelisih >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">Rp {{ number_format($kasSelisih, 0, ',', '.') }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <x-modal id="rekap-pemasukan" title="Detail Pemasukan" subtitle="Pemasukan kas periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}" size="lg">
        <dl class="space-y-3 text-sm">
            <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-3">
                <dt class="text-slate-600">Total pemasukan</dt>
                <dd class="font-semibold tabular-nums text-emerald-700">Rp {{ number_format($kasMasuk, 0, ',', '.') }}</dd>
            </div>
            <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-3">
                <dt class="text-slate-600">Total pengeluaran</dt>
                <dd class="font-semibold tabular-nums text-rose-700">Rp {{ number_format($kasKeluar, 0, ',', '.') }}</dd>
            </div>
            <div class="flex items-center justify-between gap-4">
                <dt class="font-semibold text-slate-700">Selisih</dt>
                <dd class="font-semibold tabular-nums {{ $kasSelisih >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">Rp {{ number_format($kasSelisih, 0, ',', '.') }}</dd>
            </div>
        </dl>
        <p class="mt-4 text-xs leading-relaxed text-slate-500">Angka ini mengikuti transaksi kas/keuangan yang tercatat pada periode terpilih.</p>
        <a href="{{ route('laporan.keuangan', ['tanggal_dari' => $dari, 'tanggal_sampai' => $sampai]) }}" class="mt-4 inline-flex min-h-10 items-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Buka Laporan Keuangan</a>
    </x-modal>

    <x-modal id="rekap-pengeluaran" title="Detail Pengeluaran" subtitle="Pengeluaran kas periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}" size="lg">
        <dl class="space-y-3 text-sm">
            <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-3">
                <dt class="text-slate-600">Total pengeluaran</dt>
                <dd class="font-semibold tabular-nums text-rose-700">Rp {{ number_format($kasKeluar, 0, ',', '.') }}</dd>
            </div>
            <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-3">
                <dt class="text-slate-600">Total pemasukan</dt>
                <dd class="font-semibold tabular-nums text-emerald-700">Rp {{ number_format($kasMasuk, 0, ',', '.') }}</dd>
            </div>
            <div class="flex items-center justify-between gap-4">
                <dt class="font-semibold text-slate-700">Selisih</dt>
                <dd class="font-semibold tabular-nums {{ $kasSelisih >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">Rp {{ number_format($kasSelisih, 0, ',', '.') }}</dd>
            </div>
        </dl>
        <p class="mt-4 text-xs leading-relaxed text-slate-500">Untuk rincian transaksi pengeluaran per kategori, buka laporan keuangan.</p>
        <a href="{{ route('laporan.keuangan', ['tanggal_dari' => $dari, 'tanggal_sampai' => $sampai, 'search' => 'keluar']) }}" class="mt-4 inline-flex min-h-10 items-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Buka Laporan Keuangan</a>
    </x-modal>

    <x-modal id="rekap-piutang" title="Detail Piutang" subtitle="Total sisa piutang yang belum lunas/sebagian" size="lg">
        <dl class="space-y-3 text-sm">
            <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-3">
                <dt class="text-slate-600">Total piutang (sisa)</dt>
                <dd class="font-semibold tabular-nums text-amber-700">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</dd>
            </div>
            <p class="text-xs leading-relaxed text-slate-500">Nilai ini adalah akumulasi sisa piutang saat ini, bukan hanya periode terpilih.</p>
        </dl>
        <a href="{{ route('laporan.utang-piutang', ['jenis' => 'piutang']) }}" class="mt-4 inline-flex min-h-10 items-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Buka Laporan Piutang</a>
    </x-modal>

    <x-modal id="rekap-hutang" title="Detail Hutang" subtitle="Total sisa hutang yang belum lunas/sebagian" size="lg">
        <dl class="space-y-3 text-sm">
            <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-3">
                <dt class="text-slate-600">Total hutang (sisa)</dt>
                <dd class="font-semibold tabular-nums text-slate-900">Rp {{ number_format($totalHutang, 0, ',', '.') }}</dd>
            </div>
            <p class="text-xs leading-relaxed text-slate-500">Nilai ini adalah akumulasi sisa hutang saat ini, bukan hanya periode terpilih.</p>
        </dl>
        <a href="{{ route('laporan.utang-piutang', ['jenis' => 'hutang']) }}" class="mt-4 inline-flex min-h-10 items-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Buka Laporan Hutang</a>
    </x-modal>

    <x-modal id="rekap-stok" title="Detail Stok Garam" subtitle="Sumber angka sama dengan halaman Stok Garam/Produk Jadi" size="lg">
        <div class="space-y-3">
            <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <div>
                    <p class="text-sm font-semibold text-slate-900">Garam Krosok</p>
                    <p class="text-xs text-slate-500">Stok bahan baku saat ini</p>
                </div>
                <p class="text-base font-bold tabular-nums text-slate-900">{{ number_format($stokKrosok, 0, ',', '.') }} kg</p>
            </div>
            <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <div>
                    <p class="text-sm font-semibold text-slate-900">{{ $kotakProduct->nama ?? 'Garam Kotak' }}</p>
                    <p class="text-xs text-slate-500">Produk jadi siap jual</p>
                </div>
                <p class="text-base font-bold tabular-nums text-slate-900">{{ number_format($stokKotak, 0, ',', '.') }} {{ $kotakProduct->satuan ?? 'pcs' }}</p>
            </div>
            <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                <div>
                    <p class="text-sm font-semibold text-slate-900">{{ $halusProduct->nama ?? 'Garam Halus' }}</p>
                    <p class="text-xs text-slate-500">Produk jadi siap jual</p>
                </div>
                <p class="text-base font-bold tabular-nums text-slate-900">{{ number_format($stokHalus, 0, ',', '.') }} {{ $halusProduct->satuan ?? 'ball' }}</p>
            </div>
        </div>
        <p class="mt-4 text-xs leading-relaxed text-slate-500">Catatan: stok adalah kondisi terkini (snapshot), bukan total pada rentang tanggal.</p>
        <div class="mt-4 flex flex-wrap gap-2">
            <a href="{{ route('krosok.stok.index') }}" class="inline-flex min-h-10 items-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Stok Krosok</a>
            <a href="{{ route('produk-jadi.stok.index') }}" class="inline-flex min-h-10 items-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-700">Stok Produk Jadi</a>
        </div>
    </x-modal>

    <x-modal id="rekap-aktivitas" title="Detail Aktivitas Periode" subtitle="Periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}" size="lg">
        <dl class="space-y-3 text-sm">
            <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-3">
                <dt class="text-slate-600">Total penjualan</dt>
                <dd class="font-semibold tabular-nums text-slate-900">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</dd>
            </div>
            <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-3">
                <dt class="text-slate-600">Total panen</dt>
                <dd class="font-semibold tabular-nums text-slate-900">{{ number_format($totalPanenKg, 0, ',', '.') }} kg</dd>
            </div>
            <div class="flex items-center justify-between gap-4 border-b border-slate-100 pb-3">
                <dt class="text-slate-600">Total produksi</dt>
                <dd class="font-semibold tabular-nums text-slate-900">{{ number_format($totalProduksiBatch, 0, ',', '.') }} batch</dd>
            </div>
            <div class="flex items-center justify-between gap-4">
                <dt class="font-semibold text-slate-700">Selisih kas</dt>
                <dd class="font-semibold tabular-nums {{ $kasSelisih >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">Rp {{ number_format($kasSelisih, 0, ',', '.') }}</dd>
            </div>
        </dl>
    </x-modal>
@endsection
