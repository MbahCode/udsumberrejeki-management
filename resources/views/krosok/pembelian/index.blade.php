@extends('layouts.app')

@section('title', 'Pembelian Krosok')
@section('subtitle', 'Daftar pembelian garam krosok dari supplier')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <form method="GET" action="{{ route('krosok.pembelian.index') }}" data-live-search class="flex flex-wrap items-end gap-2">
            @include('partials.search-input', ['placeholder' => 'Cari supplier / no nota...'])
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
            <div>
                <label for="supplier_id" class="block text-xs font-medium text-slate-500 mb-1">Supplier</label>
                <select name="supplier_id" id="supplier_id"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                    <option value="">Semua</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}" @selected(request('supplier_id') == $supplier->id)>{{ $supplier->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="status_bayar" class="block text-xs font-medium text-slate-500 mb-1">Status Bayar</label>
                <select name="status_bayar" id="status_bayar"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:ring focus:ring-brand-200 focus:outline-none">
                    <option value="">Semua</option>
                    <option value="belum_dibayar" @selected(request('status_bayar') === 'belum_dibayar')>Belum Dibayar</option>
                    <option value="sebagian" @selected(request('status_bayar') === 'sebagian')>Sebagian</option>
                    <option value="lunas" @selected(request('status_bayar') === 'lunas')>Lunas</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm hover:bg-slate-50">Filter</button>
            <a href="{{ route('krosok.pembelian.index') }}" class="px-4 py-2 text-slate-500 text-sm hover:text-slate-700">Reset</a>
        </form>
        <a href="{{ route('krosok.pembelian.create') }}" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700">+ Tambah Pembelian</a>
    </div>

    <div id="table-container">
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">No Nota</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Supplier</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Qty (kg)</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase tracking-wider">Total</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase tracking-wider">Metode</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-slate-200">
                    @forelse ($purchases as $purchase)
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-800">{{ $purchase->tanggal?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-600">{{ $purchase->no_nota ?: '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-800">{{ $purchase->supplier?->nama ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">{{ number_format($purchase->qty_kg, 2, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">Rp {{ number_format($purchase->total_harga, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm text-slate-600 capitalize">{{ $purchase->metode_bayar }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center">
                                @if ($purchase->status_bayar === 'lunas')
                                    <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded">Lunas</span>
                                @elseif ($purchase->status_bayar === 'sebagian')
                                    <span class="px-2 py-1 text-xs font-medium text-amber-700 bg-amber-100 rounded">Sebagian</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium text-red-700 bg-red-100 rounded">Belum Dibayar</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm">
                                <a href="{{ route('krosok.pembelian.show', $purchase) }}" class="text-brand-600 hover:text-brand-800 mr-3">Detail</a>
                                <a href="{{ route('krosok.pembelian.edit', $purchase) }}" class="text-amber-600 hover:text-amber-800 mr-3">Edit</a>
                                <form action="{{ route('krosok.pembelian.destroy', $purchase) }}" method="POST" class="inline"
                                    onsubmit="return confirm('Hapus data pembelian ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-sm text-slate-500">Belum ada data pembelian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $purchases->links() }}
    </div>
    </div>
@endsection
