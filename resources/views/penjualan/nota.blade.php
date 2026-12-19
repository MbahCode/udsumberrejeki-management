<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nota {{ $sale->kode_invoice }}</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-white text-slate-800">
    <div class="mx-auto max-w-2xl p-8">
        <div class="mb-4 flex items-center justify-between print:hidden">
            <a href="{{ route('penjualan.show', $sale) }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Kembali ke detail</a>
            <button type="button" onclick="window.print()" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Cetak</button>
        </div>

        <div id="nota" class="rounded-xl border border-slate-300 bg-white p-8 shadow-sm">
            {{-- Kop Nota --}}
            <div class="mb-1 text-center">
                <h1 class="text-2xl font-bold tracking-wide text-slate-900">UD SUMBER REJEKI</h1>
                <p class="text-sm text-slate-600">Produsen &amp; Supplier Garam</p>
            </div>
            <div class="mb-5 border-b-4 border-slate-800 pt-1"></div>
            <h2 class="mb-5 text-center text-lg font-bold uppercase tracking-[0.25em] text-slate-800">Nota Penjualan</h2>

            {{-- Info Nota --}}
            <div class="mb-6 flex justify-between text-sm">
                <div class="space-y-1">
                    <p class="text-slate-500">Kepada</p>
                    <p class="font-semibold text-slate-900">{{ $sale->customer?->nama ?? '-' }}</p>
                    @if ($sale->customer?->no_hp)
                        <p class="text-slate-600">{{ $sale->customer->no_hp }}</p>
                    @endif
                    @if ($sale->customer?->alamat)
                        <p class="max-w-[16rem] text-slate-600">{{ $sale->customer->alamat }}</p>
                    @endif
                </div>
                <div class="space-y-1 text-right">
                    <p class="text-slate-500">No. Nota</p>
                    <p class="font-semibold text-slate-900">{{ $sale->kode_invoice }}</p>
                    <p class="mt-1 text-slate-500">Tanggal</p>
                    <p class="font-semibold text-slate-900">{{ $sale->tanggal?->format('d/m/Y') }}</p>
                    @if ($sale->jatuh_tempo)
                        <p class="mt-1 text-slate-500">Jatuh Tempo</p>
                        <p class="font-semibold text-slate-900">{{ $sale->jatuh_tempo->format('d/m/Y') }}</p>
                    @endif
                </div>
            </div>

            {{-- Tabel Item --}}
            <table class="mb-6 w-full border-collapse text-sm">
                <thead>
                    <tr class="border-y-2 border-slate-800 bg-slate-50">
                        <th class="px-2 py-2 text-left font-semibold text-slate-700">No.</th>
                        <th class="px-2 py-2 text-left font-semibold text-slate-700">Produk</th>
                        <th class="px-2 py-2 text-right font-semibold text-slate-700">Qty</th>
                        <th class="px-2 py-2 text-right font-semibold text-slate-700">Harga</th>
                        <th class="px-2 py-2 text-right font-semibold text-slate-700">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sale->items as $i => $item)
                        <tr class="border-b border-slate-200">
                            <td class="px-2 py-2 text-slate-600">{{ $i + 1 }}</td>
                            <td class="px-2 py-2 text-slate-800">{{ $item->product?->nama ?? '-' }}</td>
                            <td class="px-2 py-2 text-right text-slate-800">{{ number_format($item->qty, 0, ',', '.') }}</td>
                            <td class="px-2 py-2 text-right text-slate-800">Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                            <td class="px-2 py-2 text-right text-slate-800">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{-- Total --}}
            <div class="flex justify-end">
                <dl class="w-72 space-y-1.5 text-sm">
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Subtotal</dt>
                        <dd class="text-slate-900">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</dd>
                    </div>
                    @if ($sale->diskon > 0)
                        <div class="flex justify-between">
                            <dt class="text-slate-500">Diskon</dt>
                            <dd class="text-slate-900">- Rp {{ number_format($sale->diskon, 0, ',', '.') }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between border-t-2 border-slate-800 pt-1.5">
                        <dt class="font-bold text-slate-800">Total</dt>
                        <dd class="font-bold text-slate-900">Rp {{ number_format($sale->total, 0, ',', '.') }}</dd>
                    </div>
                    @if ($sale->dp_jumlah > 0)
                        <div class="flex justify-between">
                            <dt class="text-slate-500">DP</dt>
                            <dd class="text-slate-900">Rp {{ number_format($sale->dp_jumlah, 0, ',', '.') }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <dt class="text-slate-500">Sisa Bayar</dt>
                        <dd class="font-semibold text-slate-900">Rp {{ number_format($sale->sisa_bayar, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Tanda Tangan --}}
            <div class="mt-10 flex justify-between text-sm">
                <div class="text-center">
                    <p class="text-slate-600">Hormat kami,</p>
                    <div class="mt-12 w-44 border-b border-slate-400"></div>
                    <p class="mt-1 font-semibold text-slate-800">Penjual</p>
                </div>
                <div class="text-center">
                    <p class="text-slate-600">Penerima,</p>
                    <div class="mt-12 w-44 border-b border-slate-400"></div>
                    <p class="mt-1 font-semibold text-slate-800">{{ $sale->customer?->nama ?? '________________' }}</p>
                </div>
            </div>

            <div class="mt-8 border-t border-slate-200 pt-3 text-center text-xs text-slate-500">
                <p>Terima kasih atas kepercayaan Anda. Barang yang sudah dibeli tidak dapat dikembalikan.</p>
            </div>
        </div>
    </div>
</body>

</html>
