<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Keuangan {{ $dari }} s/d {{ $sampai }}</title>
    @vite(['resources/css/app.css'])
</head>

<body class="bg-white text-slate-800">
    <div class="mx-auto max-w-4xl p-8">
        <div class="mb-4 flex items-center justify-between print:hidden">
            <a href="{{ route('laporan.keuangan', ['tanggal_dari' => $dari, 'tanggal_sampai' => $sampai]) }}" class="text-sm text-slate-500 hover:text-slate-700">&larr; Kembali</a>
            <button type="button" onclick="window.print()" class="rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white hover:bg-brand-700">Cetak</button>
        </div>

        <div class="mb-6 border-b-2 border-slate-300 pb-4 text-center">
            <h1 class="text-xl font-bold text-slate-900">UD SUMBER REJEKI</h1>
            <p class="text-sm text-slate-500">Produsen &amp; Supplier Garam</p>
            <h2 class="mt-3 text-lg font-semibold text-slate-800">Laporan Keuangan</h2>
            <p class="text-sm text-slate-500">Periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</p>
        </div>

        <table class="mb-6 w-full text-sm">
            <tbody>
                <tr>
                    <td class="py-1 text-slate-500">Total Pemasukan</td>
                    <td class="py-1 text-right font-medium text-slate-800">Rp {{ number_format($masuk, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td class="py-1 text-slate-500">Total Pengeluaran</td>
                    <td class="py-1 text-right font-medium text-slate-800">Rp {{ number_format($keluar, 0, ',', '.') }}</td>
                </tr>
                <tr class="border-t border-slate-300">
                    <td class="py-1 font-semibold text-slate-700">Selisih</td>
                    <td class="py-1 text-right font-semibold text-slate-900">Rp {{ number_format($selisih, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <h3 class="mb-2 text-sm font-semibold text-slate-700">Rincian per Kategori</h3>
        <table class="mb-6 w-full border border-slate-300 text-sm">
            <thead>
                <tr class="bg-slate-50">
                    <th class="border border-slate-300 px-3 py-2 text-left">Kategori</th>
                    <th class="border border-slate-300 px-3 py-2 text-right">Masuk</th>
                    <th class="border border-slate-300 px-3 py-2 text-right">Keluar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($byKategori as $row)
                    <tr>
                        <td class="border border-slate-300 px-3 py-2 capitalize">{{ str_replace('_', ' ', $row->kategori) }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-right">{{ $row->masuk > 0 ? 'Rp ' . number_format($row->masuk, 0, ',', '.') : '-' }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-right">{{ $row->keluar > 0 ? 'Rp ' . number_format($row->keluar, 0, ',', '.') : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="border border-slate-300 px-3 py-2 text-center text-slate-400">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>

        <h3 class="mb-2 text-sm font-semibold text-slate-700">Rincian Transaksi</h3>
        <table class="w-full border border-slate-300 text-sm">
            <thead>
                <tr class="bg-slate-50">
                    <th class="border border-slate-300 px-3 py-2 text-left">Tanggal</th>
                    <th class="border border-slate-300 px-3 py-2 text-left">Keterangan</th>
                    <th class="border border-slate-300 px-3 py-2 text-center">Rekening</th>
                    <th class="border border-slate-300 px-3 py-2 text-right">Masuk</th>
                    <th class="border border-slate-300 px-3 py-2 text-right">Keluar</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($transactions as $transaction)
                    <tr>
                        <td class="border border-slate-300 px-3 py-2 whitespace-nowrap">{{ $transaction->tanggal?->format('d/m/Y') }}</td>
                        <td class="border border-slate-300 px-3 py-2">{{ $transaction->keterangan }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-center capitalize">{{ $transaction->rekening }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-right">{{ $transaction->tipe === 'masuk' ? 'Rp ' . number_format($transaction->jumlah, 0, ',', '.') : '-' }}</td>
                        <td class="border border-slate-300 px-3 py-2 text-right">{{ $transaction->tipe === 'keluar' ? 'Rp ' . number_format($transaction->jumlah, 0, ',', '.') : '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="border border-slate-300 px-3 py-2 text-center text-slate-400">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>

        <p class="mt-8 text-right text-xs text-slate-400">Dicetak pada {{ now()->format('d/m/Y H:i') }}</p>
    </div>
</body>

</html>
