<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan</title>
    <style>
        body{font-family:DejaVu Sans,Arial,sans-serif;font-size:11px;color:#1e293b;margin:24px}
        h1{margin:0;font-size:16px;text-align:center} h2{margin:4px 0 0;font-size:13px;text-align:center;font-weight:600}
        .sub{text-align:center;color:#64748b;margin:2px 0 12px;font-size:10px}
        .hr{border-top:2px solid #334155;margin:8px 0 12px}
        table{width:100%;border-collapse:collapse;margin-top:8px}
        th,td{border:1px solid #cbd5e1;padding:5px 6px} th{background:#f1f5f9;font-size:10px;text-transform:uppercase}
        .r{text-align:right} .b{font-weight:bold}
        .summary td{border:0;padding:2px 4px}
    </style>
</head>
<body>
    <h1>UD SUMBER REJEKI</h1>
    <p class="sub">Produsen &amp; Supplier Garam</p>
    <h2>Laporan Keuangan</h2>
    <p class="sub">Periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</p>
    <div class="hr"></div>

    <table class="summary">
        <tr><td>Total Pemasukan</td><td class="r b">Rp {{ number_format($masuk, 0, ',', '.') }}</td></tr>
        <tr><td>Total Pengeluaran</td><td class="r b">Rp {{ number_format($keluar, 0, ',', '.') }}</td></tr>
        <tr><td class="b">Selisih</td><td class="r b">Rp {{ number_format($selisih, 0, ',', '.') }}</td></tr>
    </table>

    <table>
        <thead><tr><th>Tanggal</th><th>Tipe</th><th>Kategori</th><th>Keterangan</th><th>Rekening</th><th class="r">Masuk</th><th class="r">Keluar</th></tr></thead>
        <tbody>
            @forelse($transactions as $t)
                <tr>
                    <td>{{ $t->tanggal?->format('d/m/Y') }}</td>
                    <td>{{ $t->tipe }}</td>
                    <td>{{ $t->kategori }}</td>
                    <td>{{ $t->keterangan }}</td>
                    <td>{{ $t->rekening }}</td>
                    <td class="r">{{ $t->tipe === 'masuk' ? number_format($t->jumlah, 0, ',', '.') : '-' }}</td>
                    <td class="r">{{ $t->tipe === 'keluar' ? number_format($t->jumlah, 0, ',', '.') : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;color:#64748b">Tidak ada transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
