@extends('layouts.app')

@section('title', 'Laporan Produksi')
@section('subtitle', 'Rekap batch produksi')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <form method="GET" action="{{ route('laporan.produksi') }}" class="flex flex-wrap items-end gap-2 print:hidden">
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
            <a href="{{ route('laporan.produksi') }}" class="px-4 py-2 text-slate-500 text-sm hover:text-slate-700">Reset</a>
        </form>
        <button type="button" onclick="window.print()" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700 print:hidden">Cetak</button>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Kode Batch</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Krosok Dipakai (kg)</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Hasil Kotak (pcs)</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Hasil Halus (ball)</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Susut (kg)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($productions as $production)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-slate-900">{{ $production->kode_batch }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-800">{{ $production->tanggal_produksi?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">{{ number_format($production->total_kg_pakai, 2, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">{{ number_format($production->hasil_kotak_pcs, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">{{ number_format($production->hasil_halus_ball, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">{{ number_format($production->susut_kg, 2, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada data produksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
