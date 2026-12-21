@extends('layouts.app')

@section('title', 'Stok ' . $product->nama)
@section('subtitle', 'Riwayat pergerakan stok produk jadi')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('produk-jadi.stok.index') }}" data-detail-dismiss class="text-sm text-slate-500 hover:text-slate-700">&larr; Kembali ke daftar stok produk jadi</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 md:col-span-2">
            <p class="text-sm text-slate-500">Produk</p>
            <p class="mt-2 text-xl font-semibold text-slate-900">{{ $product->nama }}</p>
            <p class="text-sm text-slate-500">{{ $product->kode }} &middot; {{ $product->satuan }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <p class="text-sm text-slate-500">Stok Saat Ini</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ number_format($currentStock, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <p class="text-sm text-slate-500">Stok Minimum</p>
            <p class="mt-2 text-3xl font-semibold text-slate-900">{{ number_format($product->min_stok, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="flex items-center justify-between mb-4">
        <h3 class="text-lg font-semibold text-slate-800">Riwayat Pergerakan Stok</h3>
        <form method="GET" action="{{ route('produk-jadi.stok.show', $product) }}" class="flex flex-wrap items-end gap-2">
            <div>
                <label for="tanggal_dari" class="block text-xs font-medium text-slate-500 mb-1">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" id="tanggal_dari" value="{{ request('tanggal_dari') }}"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
            </div>
            <div>
                <label for="tanggal_sampai" class="block text-xs font-medium text-slate-500 mb-1">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" id="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
            </div>
            <button type="submit" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm hover:bg-slate-50">Filter</button>
            <a href="{{ route('produk-jadi.stok.show', $product) }}" class="px-4 py-2 text-slate-500 text-sm hover:text-slate-700">Reset</a>
        </form>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase tracking-wider">Tipe</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Keterangan</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Masuk</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Keluar</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Saldo</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($movements as $movement)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-800">{{ $movement->tanggal?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if ($movement->tipe === 'masuk')
                                    <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded">Masuk</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium text-red-700 bg-red-100 rounded">Keluar</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-700">{{ $movement->keterangan }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">{{ $movement->qty_masuk > 0 ? number_format($movement->qty_masuk, 0, ',', '.') : '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">{{ $movement->qty_keluar > 0 ? number_format($movement->qty_keluar, 0, ',', '.') : '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right font-medium text-slate-900">{{ number_format($movement->saldo_qty, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada pergerakan stok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
