@extends('layouts.app')

@section('title', 'Penjualan')
@section('subtitle', 'Catat penjualan garam dan pantau piutang')

@section('actions')
    <a href="{{ route('penjualan.create') }}"
        class="inline-flex items-center gap-2 rounded-lg bg-teal-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-teal-700">
        <x-icon name="plus" class="h-4 w-4" />
        <span>Tambah Penjualan</span>
    </a>
@endsection

@section('content')
    <div class="mb-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('penjualan.index') }}" data-live-search class="flex flex-wrap items-end gap-2">
            @include('partials.search-input', ['placeholder' => 'Cari invoice / pembeli / produk...'])
            <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
            <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
            <select name="status_bayar" class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-teal-500 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="lunas" @selected(request('status_bayar') === 'lunas')>Lunas</option>
                <option value="sebagian" @selected(request('status_bayar') === 'sebagian')>Sebagian</option>
                <option value="belum_lunas" @selected(request('status_bayar') === 'belum_lunas')>Belum Lunas</option>
            </select>
            <button type="submit" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Filter</button>
            <a href="{{ route('penjualan.index') }}" class="px-2 py-2 text-sm text-slate-500 hover:text-slate-700">Reset</a>
        </form>
    </div>

    <div id="table-container">
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Penjualan</p>
            <p class="mt-2 text-xl font-bold text-slate-800">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Belum Lunas</p>
            <p class="mt-2 text-xl font-bold text-amber-600">Rp {{ number_format($totalBelumLunas, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Jumlah Transaksi</p>
            <p class="mt-2 text-xl font-bold text-slate-800">{{ number_format($sales->total(), 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h3 class="text-base font-semibold text-slate-800">Riwayat Penjualan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Tanggal</th>
                        <th class="px-5 py-3 text-left">Invoice</th>
                        <th class="px-5 py-3 text-left">Pembeli</th>
                        <th class="px-5 py-3 text-right">Total</th>
                        <th class="px-5 py-3 text-right">Sisa</th>
                        <th class="px-5 py-3 text-center">Status</th>
                        <th class="px-5 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($sales as $sale)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-3 text-slate-700">{{ $sale->tanggal?->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 font-medium text-slate-800">{{ $sale->kode_invoice }}</td>
                            <td class="px-5 py-3 text-slate-700">{{ $sale->customer?->nama ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">Rp {{ number_format($sale->total, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">Rp {{ number_format($sale->sisa_bayar, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-center">
                                @if ($sale->status_bayar === 'lunas')
                                    <span class="rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700">Lunas</span>
                                @elseif ($sale->status_bayar === 'sebagian')
                                    <span class="rounded-md bg-amber-50 px-2 py-1 text-xs font-medium text-amber-700">Sebagian</span>
                                @else
                                    <span class="rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700">Belum Lunas</span>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-center">
                                <div class="flex items-center justify-center gap-3">
                                    <a href="{{ route('penjualan.show', $sale) }}" class="text-teal-600 hover:text-teal-800">Detail</a>
                                    <a href="{{ route('penjualan.cetak-nota', $sale) }}" class="text-slate-600 hover:text-slate-800">Nota</a>
                                    @if (! $sale->receivable?->payments->isNotEmpty())
                                        <a href="{{ route('penjualan.edit', $sale) }}" class="text-slate-600 hover:text-slate-800">Edit</a>
                                        <form action="{{ route('penjualan.destroy', $sale) }}" method="POST" onsubmit="return confirm('Hapus penjualan {{ $sale->kode_invoice }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-400">Belum ada data penjualan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $sales->links() }}
    </div>
    </div>
@endsection
