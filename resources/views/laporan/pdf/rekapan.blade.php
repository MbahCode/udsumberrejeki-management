<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Rekapan Keseluruhan &amp; Garam</title>
    <style>
        body{font-family:DejaVu Sans,Arial,sans-serif;font-size:11px;color:#1e293b;margin:24px}
        h1{margin:0;font-size:16px;text-align:center} h2{margin:4px 0 0;font-size:13px;text-align:center;font-weight:600}
        .sub{text-align:center;color:#64748b;margin:2px 0 12px;font-size:10px}
        .hr{border-top:2px solid #334155;margin:8px 0 12px}
        table{width:100%;border-collapse:collapse;margin-top:8px}
        th,td{border:1px solid #cbd5e1;padding:6px 8px} th{background:#f1f5f9;font-size:10px;text-transform:uppercase;text-align:left}
        .r{text-align:right} .b{font-weight:bold}
        h3{margin:14px 0 4px;font-size:12px}
    </style>
</head>
<body>
    <h1>UD SUMBER REJEKI</h1>
    <p class="sub">Produsen &amp; Supplier Garam</p>
    <h2>Rekapan Keseluruhan &amp; Garam</h2>
    <p class="sub">Periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</p>
    <div class="hr"></div>

    <h3>Keuangan &amp; Kewajiban</h3>
    <table>
        <tbody>
            <tr><td>Pemasukan</td><td class="r b">Rp {{ number_format($kasMasuk, 0, ',', '.') }}</td></tr>
            <tr><td>Pengeluaran</td><td class="r b">Rp {{ number_format($kasKeluar, 0, ',', '.') }}</td></tr>
            <tr><td class="b">Selisih</td><td class="r b">Rp {{ number_format($kasSelisih, 0, ',', '.') }}</td></tr>
            <tr><td>Total Piutang (sisa)</td><td class="r b">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</td></tr>
            <tr><td>Total Hutang (sisa)</td><td class="r b">Rp {{ number_format($totalHutang, 0, ',', '.') }}</td></tr>
        </tbody>
    </table>

    <h3>Stok Garam (Snapshot Saat Ini)</h3>
    <table>
        <tbody>
            <tr><td>Garam Krosok</td><td class="r b">{{ number_format($stokKrosok, 0, ',', '.') }} kg</td></tr>
            <tr><td>{{ $kotakProduct->nama ?? 'Garam Kotak' }}</td><td class="r b">{{ number_format($stokKotak, 0, ',', '.') }} {{ $kotakProduct->satuan ?? 'pcs' }}</td></tr>
            <tr><td>{{ $halusProduct->nama ?? 'Garam Halus' }}</td><td class="r b">{{ number_format($stokHalus, 0, ',', '.') }} {{ $halusProduct->satuan ?? 'ball' }}</td></tr>
        </tbody>
    </table>

    <h3>Aktivitas Periode</h3>
    <table>
        <tbody>
            <tr><td>Total Penjualan</td><td class="r b">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</td></tr>
            <tr><td>Total Panen</td><td class="r b">{{ number_format($totalPanenKg, 0, ',', '.') }} kg</td></tr>
            <tr><td>Total Produksi</td><td class="r b">{{ number_format($totalProduksiBatch, 0, ',', '.') }} batch</td></tr>
        </tbody>
    </table>
</body>
</html>
