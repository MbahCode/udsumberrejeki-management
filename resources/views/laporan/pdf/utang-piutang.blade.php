<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Utang &amp; Piutang</title>
    <style>
        body{font-family:DejaVu Sans,Arial,sans-serif;font-size:11px;color:#1e293b;margin:24px}
        h1{margin:0;font-size:16px;text-align:center} h2{margin:4px 0 0;font-size:13px;text-align:center;font-weight:600}
        .sub{text-align:center;color:#64748b;margin:2px 0 12px;font-size:10px}
        .hr{border-top:2px solid #334155;margin:8px 0 12px}
        table{width:100%;border-collapse:collapse;margin-top:8px}
        th,td{border:1px solid #cbd5e1;padding:5px 6px} th{background:#f1f5f9;font-size:10px;text-transform:uppercase}
        .r{text-align:right} .b{font-weight:bold}
        .summary td{border:0;padding:2px 4px}
        h3{margin:14px 0 4px;font-size:12px}
    </style>
</head>
<body>
    <h1>UD SUMBER REJEKI</h1>
    <p class="sub">Produsen &amp; Supplier Garam</p>
    <h2>Laporan Utang &amp; Piutang</h2>
    <p class="sub">Tagihan belum lunas</p>
    <div class="hr"></div>

    <table class="summary">
        <tr><td>Total Piutang</td><td class="r b">Rp {{ number_format($totalPiutang, 0, ',', '.') }}</td></tr>
        <tr><td>Total Hutang</td><td class="r b">Rp {{ number_format($totalHutang, 0, ',', '.') }}</td></tr>
    </table>

    <h3>Piutang</h3>
    <table>
        <thead><tr><th>Pembeli</th><th>Referensi</th><th>Tanggal</th><th>Jatuh Tempo</th><th class="r">Total</th><th class="r">Sisa</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($receivables as $r)
                <tr>
                    <td>{{ $r->customer?->nama ?? '-' }}</td>
                    <td>{{ $r->sale?->kode_invoice ?? '-' }}</td>
                    <td>{{ $r->tanggal?->format('d/m/Y') }}</td>
                    <td>{{ $r->jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                    <td class="r">{{ number_format($r->total, 0, ',', '.') }}</td>
                    <td class="r b">{{ number_format($r->sisa, 0, ',', '.') }}</td>
                    <td>{{ $r->status }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;color:#64748b">Tidak ada piutang.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h3>Hutang</h3>
    <table>
        <thead><tr><th>Pihak</th><th>Jenis</th><th>Tanggal</th><th>Jatuh Tempo</th><th class="r">Total</th><th class="r">Sisa</th><th>Status</th></tr></thead>
        <tbody>
            @forelse($payables as $p)
                <tr>
                    <td>{{ $p->pihak?->nama ?? ucfirst($p->pihak_type) }}</td>
                    <td>{{ ucfirst($p->pihak_type) }}</td>
                    <td>{{ $p->tanggal?->format('d/m/Y') }}</td>
                    <td>{{ $p->jatuh_tempo?->format('d/m/Y') ?? '-' }}</td>
                    <td class="r">{{ number_format($p->total, 0, ',', '.') }}</td>
                    <td class="r b">{{ number_format($p->sisa, 0, ',', '.') }}</td>
                    <td>{{ $p->status }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;color:#64748b">Tidak ada hutang.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
