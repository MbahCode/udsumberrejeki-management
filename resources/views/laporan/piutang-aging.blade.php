@extends('layouts.app')

@section('title', 'Laporan Piutang Aging')
@section('subtitle', 'Analisis umur piutang customer')

@section('content')
    <div class="flex items-center justify-end mb-4">
        <button type="button" onclick="window.print()" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700 print:hidden">Cetak</button>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-slate-50 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-medium text-slate-500 uppercase">Customer</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">0 - 30 hari</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">31 - 60 hari</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">61 - 90 hari</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">&gt; 90 hari</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-slate-500 uppercase">Total Piutang</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse ($data as $row)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap text-sm font-medium text-slate-900">{{ $row['customer']->nama }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">Rp {{ number_format($row['aging']['0-30'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">Rp {{ number_format($row['aging']['31-60'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">Rp {{ number_format($row['aging']['61-90'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right text-slate-800">Rp {{ number_format($row['aging']['>90'], 0, ',', '.') }}</td>
                            <td class="px-4 py-3 whitespace-nowrap text-sm text-right font-semibold text-slate-900">Rp {{ number_format($row['total'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-sm text-slate-500">Tidak ada piutang.</td></tr>
                    @endforelse
                </tbody>
                @if ($data->isNotEmpty())
                    <tfoot class="bg-slate-50 border-t border-slate-200">
                        <tr>
                            <td class="px-4 py-3 text-right text-sm font-semibold text-slate-700">Total</td>
                            <td class="px-4 py-3 text-right text-sm font-semibold text-slate-900">Rp {{ number_format($data->sum(fn ($r) => $r['aging']['0-30']), 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-sm font-semibold text-slate-900">Rp {{ number_format($data->sum(fn ($r) => $r['aging']['31-60']), 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-sm font-semibold text-slate-900">Rp {{ number_format($data->sum(fn ($r) => $r['aging']['61-90']), 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-sm font-semibold text-slate-900">Rp {{ number_format($data->sum(fn ($r) => $r['aging']['>90']), 0, ',', '.') }}</td>
                            <td class="px-4 py-3 text-right text-sm font-semibold text-slate-900">Rp {{ number_format($data->sum('total'), 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>
    </div>
@endsection
