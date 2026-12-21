@extends('layouts.app')

@section('title', 'Laporan Keuangan')
@section('subtitle', 'Pemasukan, pengeluaran, dan selisih kas')

@section('content')
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('laporan.keuangan') }}" data-live-search class="flex flex-wrap items-end gap-3">
            @include('partials.search-input', ['placeholder' => 'Cari keterangan / kategori...'])
            <div>
                <label for="tanggal_dari" class="mb-1 block text-xs font-medium text-slate-500">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" id="tanggal_dari" value="{{ $dari }}"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div>
                <label for="tanggal_sampai" class="mb-1 block text-xs font-medium text-slate-500">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" id="tanggal_sampai" value="{{ $sampai }}"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <button type="submit" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Terapkan</button>
            <a href="{{ route('laporan.keuangan.export', ['tanggal_dari' => $dari, 'tanggal_sampai' => $sampai]) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                <x-icon name="table" class="h-4 w-4" />
                <span>Excel</span>
            </a>
            <a href="{{ route('laporan.keuangan.pdf', ['tanggal_dari' => $dari, 'tanggal_sampai' => $sampai]) }}" data-pdf-preview data-pdf-title="Pratinjau Laporan Keuangan"
                class="inline-flex items-center gap-2 rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white hover:bg-rose-700">
                <x-icon name="document" class="h-4 w-4" />
                <span>PDF</span>
            </a>
            <a href="{{ route('laporan.keuangan.cetak', ['tanggal_dari' => $dari, 'tanggal_sampai' => $sampai]) }}" target="_blank"
                class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">
                <x-icon name="printer" class="h-4 w-4" />
                <span>Cetak</span>
            </a>
        </form>
    </div>

    <div id="table-container">
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Pemasukan</p>
            <p class="mt-2 text-xl font-bold text-green-600">Rp {{ number_format($masuk, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Pengeluaran</p>
            <p class="mt-2 text-xl font-bold text-red-600">Rp {{ number_format($keluar, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Selisih</p>
            <p class="mt-2 text-xl font-bold {{ $selisih >= 0 ? 'text-brand-700' : 'text-red-600' }}">Rp {{ number_format($selisih, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h3 class="text-base font-semibold text-slate-800">Rincian per Kategori</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Kategori</th>
                        <th class="px-5 py-3 text-right">Masuk</th>
                        <th class="px-5 py-3 text-right">Keluar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($byKategori as $row)
                        <tr>
                            <td class="px-5 py-3 capitalize text-slate-700">{{ str_replace('_', ' ', $row->kategori) }}</td>
                            <td class="px-5 py-3 text-right text-green-700">{{ $row->masuk > 0 ? 'Rp ' . number_format($row->masuk, 0, ',', '.') : '-' }}</td>
                            <td class="px-5 py-3 text-right text-red-600">{{ $row->keluar > 0 ? 'Rp ' . number_format($row->keluar, 0, ',', '.') : '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-5 py-8 text-center text-slate-400">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h3 class="text-base font-semibold text-slate-800">Rincian Transaksi</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Tanggal</th>
                        <th class="px-5 py-3 text-left">Keterangan</th>
                        <th class="px-5 py-3 text-center">Rekening</th>
                        <th class="px-5 py-3 text-right">Masuk</th>
                        <th class="px-5 py-3 text-right">Keluar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($transactions as $transaction)
                        <tr class="hover:bg-slate-50">
                            <td class="whitespace-nowrap px-5 py-3 text-slate-700">{{ $transaction->tanggal?->format('d/m/Y') }}</td>
                            <td class="px-5 py-3 text-slate-700">{{ $transaction->keterangan }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-center capitalize text-slate-500">{{ $transaction->rekening }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-green-700">{{ $transaction->tipe === 'masuk' ? 'Rp ' . number_format($transaction->jumlah, 0, ',', '.') : '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-red-600">{{ $transaction->tipe === 'keluar' ? 'Rp ' . number_format($transaction->jumlah, 0, ',', '.') : '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-slate-400">Belum ada transaksi pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $transactions->links() }}
    </div>
    </div>
@endsection
