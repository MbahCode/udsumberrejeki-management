<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Utang &amp; Piutang</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-white text-slate-800">
    <div class="mx-auto max-w-4xl p-8">
        <div class="mb-4 flex items-center justify-between print:hidden">
            <a href="{{ route('laporan.utang-piutang', request()->only('tanggal_dari', 'tanggal_sampai')) }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Kembali</a>
            <button type="button" onclick="window.print()" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Cetak</button>
        </div>

        <div class="mb-6 border-b-2 border-slate-300 pb-4 text-center">
            <h1 class="text-xl font-bold text-slate-900">UD SUMBER REJEKI</h1>
            <p class="text-sm text-slate-500">Produsen &amp; Supplier Garam</p>
            <h2 class="mt-3 text-lg font-semibold text-slate-800">Laporan Utang &amp; Piutang</h2>
            @if (request()->filled('tanggal_dari') || request()->filled('tanggal_sampai'))
                <p class="text-sm text-slate-500">
                    Periode
                    {{ request('tanggal_dari') ? \Carbon\Carbon::parse(request('tanggal_dari'))->format('d/m/Y') : '...' }}
                    s/d
                    {{ request('tanggal_sampai') ? \Carbon\Carbon::parse(request('tanggal_sampai'))->format('d/m/Y') : '...' }}
                </p>
            @else
                <p class="text-sm text-slate-500">Seluruh tagihan belum lunas</p>
            @endif
        </div>

        <table class="mb-6 w-full text-sm">
            <tbody>
                <tr>
                    <td class="py-1 text-slate-500">Total Piutang</td>
                    <td class="py-1 text-right font-medium text-slate-800">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="py-1 text-slate-500">Total Hutang</td>
                    <td class="py-1 text-right font-medium text-slate-800">Rp {{ number_format($totalHutang, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <h3 class="mb-2 text-sm font-semibold text-slate-700">Piutang Pembeli</h3>
        <table class="mb-6 w-full border border-slate-300 text-sm">
            <thead>
                <tr class="bg-slate-50">
                    <th class="border border-slate-300 px-3 py-2 text-left">Invoice</th>
                    <th class="border border-slate-300 px-3 py-2 text-left">Pembeli</th>
                    <th class="border border-slate-300 px-3 py-2 text-left">Jatuh Tempo</th>
                    <th class="border border-slate-300 px-3 py-2 text-right">Total</th>
                    <th class="border border-slate-300 px-3 py-2 text-right">Dibayar</th>
                    <th class="border border-slate-300 px-3 py-2 text-right">Sisa</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($receivables as $receivable)
                    <tr>
                        <td class="border border-slate-300 px-3 py-2 whitespace-nowrap">{{ $receivable->sale?->kode_invoice ?? '-' }}</td>
                        <td class="border border-slate-300 px-3 py-2">{{ $receivable->customer?->nama ?? '-' }}</td>
                        <td class="border border-slate-300 px-3 py-2 whitespace-nowrap">{{ $receivable->jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-right">Rp {{ number_format($receivable->total, 0, ',', '.') }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-right">Rp {{ number_format($receivable->terbayar, 0, ',', '.') }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-right">Rp {{ number_format($receivable->sisa, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="border border-slate-300 px-3 py-2 text-center text-slate-400">Tidak ada piutang.</td></tr>
                @endforelse
            </tbody>
        </table>

        <h3 class="mb-2 text-sm font-semibold text-slate-700">Hutang ke Petani / Supplier</h3>
        <table class="w-full border border-slate-300 text-sm">
            <thead>
                <tr class="bg-slate-50">
                    <th class="border border-slate-300 px-3 py-2 text-left">Pihak</th>
                    <th class="border border-slate-300 px-3 py-2 text-left">Tanggal</th>
                    <th class="border border-slate-300 px-3 py-2 text-left">Jatuh Tempo</th>
                    <th class="border border-slate-300 px-3 py-2 text-right">Total</th>
                    <th class="border border-slate-300 px-3 py-2 text-right">Dibayar</th>
                    <th class="border border-slate-300 px-3 py-2 text-right">Sisa</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($payables as $payable)
                    <tr>
                        <td class="border border-slate-300 px-3 py-2">{{ $payable->pihak?->nama ?? '-' }}</td>
                        <td class="border border-slate-300 px-3 py-2 whitespace-nowrap">{{ $payable->tanggal?->format('d/m/Y') }}</td>
                        <td class="border border-slate-300 px-3 py-2 whitespace-nowrap">{{ $payable->jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-right">Rp {{ number_format($payable->total, 0, ',', '.') }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-right">Rp {{ number_format($payable->terbayar, 0, ',', '.') }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-right">Rp {{ number_format($payable->sisa, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="border border-slate-300 px-3 py-2 text-center text-slate-400">Tidak ada hutang.</td></tr>
                @endforelse
            </tbody>
        </table>

        <p class="mt-8 text-right text-xs text-slate-400">Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>

</html>
