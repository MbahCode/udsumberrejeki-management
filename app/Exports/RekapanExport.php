<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RekapanExport implements Export, FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(private readonly array $data) {}

    public function collection(): Collection
    {
        return collect([
            (object) ['kelompok' => 'Keuangan', 'keterangan' => 'Total Pemasukan', 'nilai' => $this->data['kasMasuk']],
            (object) ['kelompok' => 'Keuangan', 'keterangan' => 'Total Pengeluaran', 'nilai' => $this->data['kasKeluar']],
            (object) ['kelompok' => 'Keuangan', 'keterangan' => 'Selisih', 'nilai' => $this->data['kasSelisih']],
            (object) ['kelompok' => 'Utang/Piutang', 'keterangan' => 'Total Piutang (sisa)', 'nilai' => $this->data['totalPiutang']],
            (object) ['kelompok' => 'Utang/Piutang', 'keterangan' => 'Total Hutang (sisa)', 'nilai' => $this->data['totalHutang']],
            (object) ['kelompok' => 'Stok Garam Krosok', 'keterangan' => 'Stok Krosok (kg)', 'nilai' => $this->data['stokKrosok']],
            (object) ['kelompok' => 'Stok Produk Jadi', 'keterangan' => 'Garam Kotak (pcs)', 'nilai' => $this->data['stokKotak']],
            (object) ['kelompok' => 'Stok Produk Jadi', 'keterangan' => 'Garam Halus (ball)', 'nilai' => $this->data['stokHalus']],
            (object) ['kelompok' => 'Aktivitas', 'keterangan' => 'Total Penjualan (Rp)', 'nilai' => $this->data['totalPenjualan']],
            (object) ['kelompok' => 'Aktivitas', 'keterangan' => 'Total Panen (kg)', 'nilai' => $this->data['totalPanenKg']],
            (object) ['kelompok' => 'Aktivitas', 'keterangan' => 'Total Produksi (batch)', 'nilai' => $this->data['totalProduksiBatch']],
        ]);
    }

    public function headings(): array
    {
        return ['Kelompok', 'Keterangan', 'Nilai'];
    }

    public function map(mixed $row): array
    {
        return [$row->kelompok, $row->keterangan, $row->nilai];
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [1 => ['font' => ['bold' => true]]];
    }

    public function title(): string
    {
        return 'Rekapan';
    }
}
