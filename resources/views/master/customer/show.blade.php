@extends('layouts.app')

@section('title', 'Detail Customer')
@section('subtitle', $customer->nama)

@section('content')
    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('master.customer.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Kembali ke daftar customer</a>
        <div class="flex gap-2">
            <a href="{{ route('master.customer.edit', $customer) }}" class="px-4 py-2 bg-amber-500 text-white rounded-lg text-sm font-medium hover:bg-amber-600">Edit</a>
            <form action="{{ route('master.customer.destroy', $customer) }}" method="POST" data-confirm data-confirm-message="Hapus data customer ini?">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-white border border-red-300 text-red-600 rounded-lg text-sm hover:bg-red-50">Hapus</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 lg:col-span-1">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Informasi Customer</h3>
            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-slate-500">Kode</dt>
                    <dd class="font-medium text-slate-900">{{ $customer->kode }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Nama</dt>
                    <dd class="font-medium text-slate-900">{{ $customer->nama }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">No HP</dt>
                    <dd class="font-medium text-slate-900">{{ $customer->no_hp ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Tipe</dt>
                    <dd class="font-medium text-slate-900 capitalize">{{ $customer->tipe }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Limit Utang</dt>
                    <dd class="font-medium text-slate-900">Rp {{ number_format($customer->limit_utang, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Alamat</dt>
                    <dd class="font-medium text-slate-900">{{ $customer->alamat ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Status</dt>
                    <dd>
                        @if ($customer->status === 'aktif')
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
                <h3 class="text-lg font-semibold text-slate-800">Riwayat Penjualan</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Invoice</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Total</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($customer->sales as $sale)
                            <tr>
                                <td class="px-4 py-3 text-sm text-slate-800">
                                    <a href="{{ route('penjualan.show', $sale) }}" class="text-brand-600 hover:text-brand-800">{{ $sale->kode_invoice }}</a>
                                </td>
                                <td class="px-4 py-3 text-sm text-slate-800">{{ $sale->tanggal?->format('d/m/Y') }}</td>
                                <td class="px-4 py-3 text-sm text-right text-slate-800">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                                <td class="px-4 py-3 text-center text-sm text-slate-600">{{ str_replace('_', ' ', $sale->status_bayar) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada transaksi penjualan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-200">
            <h3 class="text-lg font-semibold text-slate-800">Daftar Piutang</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Jatuh Tempo</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Total</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Sisa</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($customer->receivables as $receivable)
                        <tr>
                            <td class="px-4 py-3 text-sm text-slate-800">{{ $receivable->tanggal?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-sm text-slate-800">{{ $receivable->jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-right text-slate-800">Rp {{ number_format($receivable->total, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-sm text-right text-slate-800">Rp {{ number_format($receivable->sisa, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-center text-sm text-slate-600">{{ str_replace('_', ' ', $receivable->status) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-6 text-center text-sm text-slate-500">Tidak ada piutang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
