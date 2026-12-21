@extends('layouts.app')

@section('title', 'Laporan Utang & Piutang')
@section('subtitle', 'Daftar tagihan belum lunas beserta sisa')

@section('content')
    <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
        <form method="GET" action="{{ route('laporan.utang-piutang') }}" data-live-search class="flex flex-wrap items-end gap-3">
            @include('partials.search-input', ['placeholder' => 'Cari pembeli / petani / supplier / invoice...'])
            <div>
                <label for="tanggal_dari" class="mb-1 block text-xs font-medium text-slate-500">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" id="tanggal_dari" value="{{ request('tanggal_dari') }}"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <div>
                <label for="tanggal_sampai" class="mb-1 block text-xs font-medium text-slate-500">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" id="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
            </div>
            <button type="submit" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">Terapkan</button>
            <a href="{{ route('laporan.utang-piutang.export', request()->only('tanggal_dari', 'tanggal_sampai')) }}"
                class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                <x-icon name="table" class="h-4 w-4" />
                <span>Excel</span>
            </a>
            <a href="{{ route('laporan.utang-piutang.pdf', request()->only('tanggal_dari', 'tanggal_sampai')) }}" data-pdf-preview data-pdf-title="Pratinjau Laporan Utang & Piutang"
                class="inline-flex items-center gap-2 rounded-lg bg-rose-600 px-4 py-2 text-sm font-medium text-white hover:bg-rose-700">
                <x-icon name="document" class="h-4 w-4" />
                <span>PDF</span>
            </a>
            <a href="{{ route('laporan.utang-piutang.cetak', request()->only('tanggal_dari', 'tanggal_sampai')) }}" target="_blank"
                class="inline-flex items-center gap-2 rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">
                <x-icon name="printer" class="h-4 w-4" />
                <span>Cetak</span>
            </a>
        </form>
    </div>

    <div id="table-container">
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Piutang</p>
            <p class="mt-2 text-xl font-bold text-amber-600">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Total Hutang</p>
            <p class="mt-2 text-xl font-bold text-red-600">Rp {{ number_format($totalHutang, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="mb-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h3 class="text-base font-semibold text-slate-800">Piutang Pembeli</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Invoice</th>
                        <th class="px-5 py-3 text-left">Pembeli</th>
                        <th class="px-5 py-3 text-left">Tanggal</th>
                        <th class="px-5 py-3 text-right">Total Tagihan</th>
                        <th class="px-5 py-3 text-right">Dibayar</th>
                        <th class="px-5 py-3 text-right">Sisa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($receivables as $receivable)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-3 font-medium text-slate-800">{{ $receivable->sale?->kode_invoice ?? '-' }}</td>
                            <td class="px-5 py-3 text-slate-700">{{ $receivable->customer?->nama ?? '-' }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-slate-700">{{ $receivable->tanggal?->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">Rp {{ number_format($receivable->total, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">Rp {{ number_format($receivable->terbayar, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right font-medium text-amber-600">Rp {{ number_format($receivable->sisa, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">Tidak ada piutang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $receivables->links() }}
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="border-b border-slate-100 px-5 py-4">
            <h3 class="text-base font-semibold text-slate-800">Hutang ke Petani / Supplier</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="border-b border-slate-100 bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3 text-left">Pihak</th>
                        <th class="px-5 py-3 text-left">Tanggal</th>
                        <th class="px-5 py-3 text-right">Total Tagihan</th>
                        <th class="px-5 py-3 text-right">Dibayar</th>
                        <th class="px-5 py-3 text-right">Sisa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($payables as $payable)
                        <tr>
                            <td class="px-5 py-3">
                                <p class="font-medium text-slate-800">{{ $payable->pihak?->nama ?? '-' }}</p>
                                <p class="text-xs capitalize text-slate-400">{{ $payable->pihak_type }}</p>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3 text-slate-700">{{ $payable->tanggal?->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">Rp {{ number_format($payable->total, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right text-slate-700">Rp {{ number_format($payable->terbayar, 0, ',', '.') }}</td>
                            <td class="whitespace-nowrap px-5 py-3 text-right font-medium text-red-600">Rp {{ number_format($payable->sisa, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-8 text-center text-slate-400">Tidak ada hutang.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $payables->links() }}
    </div>
    </div>
@endsection
