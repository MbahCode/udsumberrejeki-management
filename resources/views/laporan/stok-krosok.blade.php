@extends('layouts.app')

@section('title', 'Laporan Stok Krosok')
@section('subtitle', 'Pergerakan stok garam krosok')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <form method="GET" action="{{ route('laporan.stok-krosok') }}" class="flex flex-wrap items-end gap-2 print:hidden">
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
            <a href="{{ route('laporan.stok-krosok') }}" class="px-4 py-2 text-slate-500 text-sm hover:text-slate-700">Reset</a>
        </form>
        <button type="button" onclick="window.print()" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700 print:hidden">Cetak</button>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-6">
        <p class="text-sm text-slate-500">Stok Krosok Saat Ini</p>
        <p class="mt-1 text-3xl font-semibold text-slate-900">{{ number_format($currentStock, 2, ',', '.') }} <span class="text-base font-normal text-slate-500">kg</span></p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Keterangan</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Masuk (kg)</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Keluar (kg)</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Saldo (kg)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($movements as $movement)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-800">{{ $movement->tanggal?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-sm text-slate-700">{{ $movement->keterangan }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">{{ $movement->qty_kg_masuk > 0 ? number_format($movement->qty_kg_masuk, 2, ',', '.') : '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">{{ $movement->qty_kg_keluar > 0 ? number_format($movement->qty_kg_keluar, 2, ',', '.') : '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right font-medium text-slate-900">{{ number_format($movement->saldo_kg, 2, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
