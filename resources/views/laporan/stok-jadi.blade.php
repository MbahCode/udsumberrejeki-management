@extends('layouts.app')

@section('title', 'Laporan Stok Produk Jadi')
@section('subtitle', 'Rekap stok produk jadi')

@section('content')
    <div class="flex items-center justify-end mb-4">
        <button type="button" onclick="window.print()" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700 print:hidden">Cetak</button>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Kode</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Produk</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Satuan</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Stok</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Min. Stok</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($stockData as $row)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-600">{{ $row['product']->kode }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-800">{{ $row['product']->nama }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-600">{{ $row['product']->satuan }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">{{ number_format($row['current_stock'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-600">{{ number_format($row['min_stock'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if ($row['is_low'])
                                    <span class="px-2 py-1 text-xs font-medium text-red-700 bg-red-100 rounded">Stok Menipis</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded">Aman</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada produk jadi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
