@extends('layouts.app')

@section('title', 'Laporan Hutang')
@section('subtitle', 'Rekap hutang ke petani dan supplier')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <form method="GET" action="{{ route('laporan.hutang') }}" class="flex flex-wrap items-end gap-2 print:hidden">
            <div>
                <label for="pihak_type" class="block text-xs font-medium text-slate-500 mb-1">Pihak</label>
                <select name="pihak_type" id="pihak_type"
                    class="rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-brand-500 focus:outline-none">
                    <option value="">Semua</option>
                    <option value="petani" @selected(request('pihak_type') === 'petani')>Petani</option>
                    <option value="supplier" @selected(request('pihak_type') === 'supplier')>Supplier</option>
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 rounded-lg text-sm hover:bg-slate-50">Tampilkan</button>
            <a href="{{ route('laporan.hutang') }}" class="px-4 py-2 text-slate-500 text-sm hover:text-slate-700">Reset</a>
        </form>
        <button type="button" onclick="window.print()" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700 print:hidden">Cetak</button>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6 mb-6">
        <p class="text-sm text-slate-500">Total Hutang</p>
        <p class="mt-1 text-3xl font-semibold text-slate-900">Rp {{ number_format($totalHutang, 0, ',', '.') }}</p>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Pihak</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-slate-500 uppercase">Tipe</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Tanggal</th>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Jatuh Tempo</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Total</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Sisa</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($payables as $payable)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-800">{{ $payable->pihak?->nama ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-center text-sm text-slate-600 capitalize">{{ $payable->pihak_type }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-800">{{ $payable->tanggal?->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-slate-800">{{ $payable->jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">Rp {{ number_format($payable->total, 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right font-medium text-red-600">Rp {{ number_format($payable->sisa, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada hutang.</td></tr>
                    @endforelse
                </tbody>
                @if ($payables->isNotEmpty())
                    <tfoot class="bg-slate-50 border-t border-slate-200">
                        <tr>
                            <td colspan="5" class="px-4 py-3 text-right text-sm font-semibold text-slate-700">Total Sisa</td>
                            <td class="px-4 py-3 text-right text-sm font-semibold text-slate-900">Rp {{ number_format($totalHutang, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
@endsection
