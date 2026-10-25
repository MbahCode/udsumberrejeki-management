@extends('layouts.app')

@section('title', 'Nota ' . $sale->kode_invoice)
@section('subtitle', 'Nota penjualan ' . $sale->kode_invoice)

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="flex items-center justify-between mb-4 print:hidden">
            <a href="{{ route('penjualan.show', $sale) }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Kembali ke detail</a>
            <button type="button" onclick="window.print()" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700">Cetak</button>
        </div>

        <div id="nota" class="bg-white rounded-xl border border-slate-200 shadow-sm p-8">
            <div class="text-center border-b border-slate-300 pb-4 mb-4">
                <h1 class="text-xl font-bold text-slate-900">UD SUMBER REJEKI</h1>
                <p class="text-sm text-slate-500">Produsen &amp; Supplier Garam</p>
            </div>

            <div class="flex justify-between text-sm mb-6">
                <div>
                    <p class="text-slate-500">Kepada:</p>
                    <p class="font-semibold text-slate-900">{{ $sale->customer?->nama ?? '-' }}</p>
                    @if ($sale->customer?->no_hp)
                        <p class="text-slate-600">{{ $sale->customer->no_hp }}</p>
                    @endif
                </div>
                <div class="text-right">
                    <p class="text-slate-500">No. Invoice</p>
                    <p class="font-semibold text-slate-900">{{ $sale->kode_invoice }}</p>
                    <p class="text-slate-500 mt-1">Tanggal</p>
                    <p class="font-semibold text-slate-900">{{ $sale->tanggal?->format('d/m/Y') }}</p>
                </div>
            </div>

            <table class="w-full text-sm mb-6">
                <thead>
                    <tr class="border-b-2 border-slate-300">
                        <th class="py-2 text-left font-semibold text-slate-700">Produk</th>
                        <th class="py-2 text-right font-semibold text-slate-700">Qty</th>
                        <th class="py-2 text-right font-semibold text-slate-700">Harga</th>
                        <th class="py-2 text-right font-semibold text-slate-700">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sale->items as $item)
                        <tr class="border-b border-slate-100">
                            <td class="py-2 text-slate-800">{{ $item->product?->nama ?? '-' }}</td>
                            <td class="py-2 text-right text-slate-800">{{ number_format($item->qty, 0, ',', '.') }}</td>
                            <td class="py-2 text-right text-slate-800">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                            <td class="py-2 text-right text-slate-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="flex justify-end">
                <dl class="w-64 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Subtotal</dt>
                        <dd class="text-slate-900">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Diskon</dt>
                        <dd class="text-slate-900">Rp {{ number_format($sale->diskon, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between border-t border-slate-300 pt-2">
                        <dt class="font-semibold text-slate-700">Total</dt>
                        <dd class="font-semibold text-slate-900">Rp {{ number_format($sale->total, 0, ',', '.') }}</dd>
                    </div>
                    @if ($sale->dp_jumlah > 0)
                        <div class="flex justify-between">
                            <dt class="text-slate-500">DP</dt>
                            <dd class="text-slate-900">Rp {{ number_format($sale->dp_jumlah, 0, ',', '.') }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Sisa Bayar</dt>
                        <dd class="font-semibold text-red-600">Rp {{ number_format($sale->sisa_bayar, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="mt-8 pt-4 border-t border-slate-200 text-center text-xs text-slate-500">
                <p>Terima kasih atas kepercayaan Anda.</p>
                <p>Barang yang sudah dibeli tidak dapat dikembalikan.</p>
            </div>
        </div>
    </div>
@endsection
