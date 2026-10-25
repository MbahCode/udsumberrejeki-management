@extends('layouts.app')

@section('title', 'Detail Supplier')
@section('subtitle', $supplier->nama)

@section('content')
    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('master.supplier.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Kembali ke daftar supplier</a>
        <div class="flex gap-2">
            <a href="{{ route('master.supplier.edit', $supplier) }}" class="px-4 py-2 bg-amber-500 text-white rounded-lg text-sm font-medium hover:bg-amber-600">Edit</a>
            <form action="{{ route('master.supplier.destroy', $supplier) }}" method="POST" onsubmit="return confirm('Hapus data supplier ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-white border border-red-300 text-red-600 rounded-lg text-sm hover:bg-red-50">Hapus</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 lg:col-span-1">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Informasi Supplier</h3>
            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-slate-500">Kode</dt>
                    <dd class="font-medium text-slate-900">{{ $supplier->kode }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Nama</dt>
                    <dd class="font-medium text-slate-900">{{ $supplier->nama }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Kontak</dt>
                    <dd class="font-medium text-slate-900">{{ $supplier->kontak ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">NPWP</dt>
                    <dd class="font-medium text-slate-900">{{ $supplier->npwp ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Alamat</dt>
                    <dd class="font-medium text-slate-900">{{ $supplier->alamat ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Status</dt>
                    <dd>
                        @if ($supplier->status === 'aktif')
                            <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded">Aktif</span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium text-slate-600 bg-slate-100 rounded">Nonaktif</span>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm lg:col-span-2">
            <div class="px-6 py-4 border-b border-slate-200">
                <h3 class="text-lg font-semibold text-slate-800">Riwayat Pembelian</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">No Nota</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Qty (kg)</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Total</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase">Status Bayar</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($supplier->krosokPurchases as $purchase)
                            <tr>
                                <td class="px-4 py-3 text-sm text-slate-800">{{ $purchase->tanggal?->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-sm text-slate-800">{{ $purchase->no_nota ?: '-' }}</td>
                                <td class="px-4 py-3 text-sm text-right text-slate-800">{{ number_format($purchase->qty_kg, 2, ',', '.') }}</td>
                                <td class="px-4 py-3 text-sm text-right text-slate-800">Rp {{ number_format($purchase->total_harga, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-center text-sm text-slate-600">{{ str_replace('_', ' ', $purchase->status_bayar) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada data pembelian.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-200">
            <h3 class="text-lg font-semibold text-slate-800">Daftar Hutang</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Total</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Terbayar</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Sisa</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($supplier->payables as $payable)
                        <tr>
                            <td class="px-4 py-3 text-sm text-slate-800">{{ $payable->tanggal?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-sm text-right text-slate-800">Rp {{ number_format($payable->total, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-sm text-right text-slate-800">Rp {{ number_format($payable->terbayar, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-sm text-right text-slate-800">Rp {{ number_format($payable->sisa, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center text-sm text-slate-600">{{ str_replace('_', ' ', $payable->status) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-sm text-slate-500">Tidak ada hutang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
