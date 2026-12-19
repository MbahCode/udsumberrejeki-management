@extends('layouts.app')

@section('title', 'Rekapan Keseluruhan & Garam')
@section('subtitle', 'Ringkasan keuangan, stok garam, dan aktivitas usaha')

@section('content')
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('laporan.rekapan') }}" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="tanggal_dari" class="mb-1 block text-xs font-medium text-slate-500">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" id="tanggal_dari" value="{{ $dari }}"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div>
                <label for="tanggal_sampai" class="mb-1 block text-xs font-medium text-slate-500">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" id="tanggal_sampai" value="{{ $sampai }}"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <button type="submit" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Terapkan</button>
            <a href="{{ route('laporan.rekapan.export', ['tanggal_dari' => $dari, 'tanggal_sampai' => $sampai]) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                <x-icon name="table" class="h-4 w-4" /><span>Excel</span>
            </a>
            <a href="{{ route('laporan.rekapan.pdf', ['tanggal_dari' => $dari, 'tanggal_sampai' => $sampai]) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white hover:bg-rose-700">
                <x-icon name="document" class="h-4 w-4" /><span>PDF</span>
            </a>
        </form>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Pemasukan</p>
            <p class="mt-2 text-xl font-bold text-green-600">Rp {{ number_format($kasMasuk, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Pengeluaran</p>
            <p class="mt-2 text-xl font-bold text-red-600">Rp {{ number_format($kasKeluar, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Piutang</p>
            <p class="mt-2 text-xl font-bold text-amber-600">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Hutang</p>
            <p class="mt-2 text-xl font-bold text-slate-800">Rp {{ number_format($totalHutang, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="mb-3 text-base font-semibold text-slate-800">Stok Garam</h3>
            <table class="w-full text-sm">
                <tbody class="divide-y divide-slate-100">
                    <tr><td class="py-2 text-slate-500">Garam Krosok</td><td class="py-2 text-right font-medium text-slate-800">{{ number_format($stokKrosok, 0, ',', '.') }} kg</td></tr>
                    <tr><td class="py-2 text-slate-500">Garam Kotak</td><td class="py-2 text-right font-medium text-slate-800">{{ number_format($stokKotak, 0, ',', '.') }} pcs</td></tr>
                    <tr><td class="py-2 text-slate-500">Garam Halus</td><td class="py-2 text-right font-medium text-slate-800">{{ number_format($stokHalus, 0, ',', '.') }} ball</td></tr>
                </tbody>
            </table>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h3 class="mb-3 text-base font-semibold text-slate-800">Aktivitas Periode</h3>
            <table class="w-full text-sm">
                <tbody class="divide-y divide-slate-100">
                    <tr><td class="py-2 text-slate-500">Total Penjualan</td><td class="py-2 text-right font-medium text-slate-800">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</td></tr>
                    <tr><td class="py-2 text-slate-500">Total Panen</td><td class="py-2 text-right font-medium text-slate-800">{{ number_format($totalPanenKg, 0, ',', '.') }} kg</td></tr>
                    <tr><td class="py-2 text-slate-500">Total Produksi</td><td class="py-2 text-right font-medium text-slate-800">{{ number_format($totalProduksiBatch, 0, ',', '.') }} batch</td></tr>
                    <tr><td class="py-2 font-semibold text-slate-700">Selisih Kas</td><td class="py-2 text-right font-semibold {{ $kasSelisih >= 0 ? 'text-green-600' : 'text-red-600' }}">Rp {{ number_format($kasSelisih, 0, ',', '.') }}</td></tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
