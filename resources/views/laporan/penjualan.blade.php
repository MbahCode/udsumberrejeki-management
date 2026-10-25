@extends('layouts.app')

@section('title', 'Laporan Penjualan')
@section('subtitle', 'Rekap transaksi penjualan')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <form method="GET" action="{{ route('laporan.penjualan') }}" class="flex flex-wrap items-end gap-2 print:hidden">
            <div>
                <label for="tanggal_dari" class="block text-xs font-medium text-slate-500 mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" id="tanggal_dari" value="{{ request('tanggal_dari') }}"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div>
                <label for="tanggal_sampai" class="block text-xs font-medium text-slate-500 mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" id="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <button type="submit" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm hover:bg-slate-50">Tampilkan</button>
            <a href="{{ route('laporan.penjualan') }}" class="px-4 py-2 text-slate-500 text-sm hover:text-slate-700">Reset</a>
        </form>
        <button type="button" onclick="window.print()" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700 print:hidden">Cetak</button>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-6">
        <p class="text-sm text-slate-500">Total Penjualan</p>
        <p class="mt-1 text-3xl font-semibold text-slate-900">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Invoice</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Customer</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase">Metode</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Total</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Sisa Bayar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($sales as $sale)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-800">{{ $sale->tanggal?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-800">{{ $sale->kode_invoice }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-800">{{ $sale->customer?->nama ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm text-slate-600 capitalize">{{ $sale->metode_bayar }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">Rp {{ number_format($sale->sisa_bayar, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada data penjualan.</td></tr>
                    @endforelse
                </tbody>
                @if ($sales->isNotEmpty())
                    <tfoot class="bg-slate-50 border-t border-slate-200">
                        <tr>
                            <td colspan="4" class="px-4 py-3 text-right text-sm font-semibold text-slate-700">Total</td>
                            <td class="px-4 py-3 text-right text-sm font-semibold text-slate-900">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
@endsection
