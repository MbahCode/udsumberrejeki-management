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

class KeuanganExport implements Export, FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(
        private readonly Collection $transactions,
        private readonly string $dari,
        private readonly string $sampai,
    ) {}

    public function collection(): Collection
    {
        return $this->transactions;
    }

    public function headings(): array
    {
        return ['Tanggal', 'Tipe', 'Kategori', 'Keterangan', 'Rekening', 'Masuk', 'Keluar'];
    }

    public function map(mixed $row): array
    {
        return [
            $row->tanggal?->format('d/m/Y'),
            $row->tipe,
            $row->kategori,
            $row->keterangan,
            $row->rekening,
            $row->tipe === 'masuk' ? (float) $row->jumlah : 0,
            $row->tipe === 'keluar' ? (float) $row->jumlah : 0,
        ];
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [1 => ['font' => ['bold' => true]]];
    }

    public function title(): string
    {
        return 'Keuangan';
    }
}
