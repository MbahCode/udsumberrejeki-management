@extends('layouts.app')

@section('title', 'Detail Produk')
@section('subtitle', $produk->nama)

@section('content')
    <div class="flex items-center justify-between mb-4">
        <a href="{{ route('master.produk.index') }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Kembali ke daftar produk</a>
        <div class="flex gap-2">
            <a href="{{ route('master.produk.edit', $produk) }}" class="px-4 py-2 bg-amber-500 text-white rounded-lg text-sm font-medium hover:bg-amber-600">Edit</a>
            <form action="{{ route('master.produk.destroy', $produk) }}" method="POST" data-confirm data-confirm-message="Hapus data produk ini?">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-white border border-red-300 text-red-600 rounded-lg text-sm hover:bg-red-50">Hapus</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 lg:col-span-1">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Informasi Produk</h3>
            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-slate-500">Kode</dt>
                    <dd class="font-medium text-slate-900">{{ $produk->kode }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Nama</dt>
                    <dd class="font-medium text-slate-900">{{ $produk->nama }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Satuan</dt>
                    <dd class="font-medium text-slate-900">{{ $produk->satuan }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Harga Jual Default</dt>
                    <dd class="font-medium text-slate-900">Rp {{ number_format($produk->harga_jual_default, 0, ',', '.') }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Minimal Stok</dt>
                    <dd class="font-medium text-slate-900">{{ number_format($produk->min_stok, 0, ',', '.') }} {{ $produk->satuan }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Deskripsi</dt>
                    <dd class="font-medium text-slate-900">{{ $produk->deskripsi ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-slate-500">Status</dt>
                    <dd>
                        @if ($produk->status === 'aktif')
                            <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded">Aktif</span>
                        @else
                            <span class="px-2 py-1 text-xs font-medium text-slate-600 bg-slate-100 rounded">Nonaktif</span>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 lg:col-span-1 flex flex-col justify-center">
            <p class="text-sm font-medium text-slate-500">Stok Saat Ini</p>
            <p class="text-4xl font-bold {{ $currentStock <= $produk->min_stok ? 'text-red-600' : 'text-slate-900' }} mt-2">
                {{ number_format($currentStock, 0, ',', '.') }}
            </p>
            <p class="text-sm text-slate-500 mt-1">{{ $produk->satuan }}</p>
            @if ($currentStock <= $produk->min_stok)
                <span class="mt-3 inline-flex px-2 py-1 text-xs font-medium text-red-700 bg-red-100 rounded w-max">Stok menipis</span>
            @endif
        </div>

        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 lg:col-span-1 flex flex-col justify-center">
            <p class="text-sm font-medium text-slate-500">Total Pergerakan Stok</p>
            <p class="text-4xl font-bold text-slate-900 mt-2">{{ $stockMovements->count() }}</p>
            <a href="{{ route('produk-jadi.stok.show', $produk) }}" class="mt-3 text-sm text-brand-600 hover:text-brand-800">Lihat kartu stok &rarr;</a>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <div class="px-6 py-4 border-b border-slate-200">
            <h3 class="text-lg font-semibold text-slate-800">Pergerakan Stok</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase">Tipe</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Keterangan</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Masuk</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Keluar</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Saldo</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($stockMovements as $movement)
                        <tr>
                            <td class="px-4 py-3 text-sm text-slate-800">{{ $movement->tanggal?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 text-center">
                                @if ($movement->tipe === 'masuk')
                                    <span class="px-2 py-1 text-xs font-medium text-green-700 bg-green-100 rounded">Masuk</span>
                                @else
                                    <span class="px-2 py-1 text-xs font-medium text-red-700 bg-red-100 rounded">Keluar</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-slate-600">{{ $movement->keterangan ?: '-' }}</td>
                            <td class="px-4 py-3 text-sm text-right text-slate-800">{{ $movement->qty_masuk ?: '-' }}</td>
                            <td class="px-4 py-3 text-sm text-right text-slate-800">{{ $movement->qty_keluar ?: '-' }}</td>
                            <td class="px-4 py-3 text-sm text-right font-medium text-slate-900">{{ number_format($movement->saldo_qty, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-6 text-center text-sm text-slate-500">Belum ada pergerakan stok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
