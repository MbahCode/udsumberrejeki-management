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

class UtangPiutangExport implements Export, FromCollection, ShouldAutoSize, WithHeadings, WithMapping, WithStyles, WithTitle
{
    public function __construct(
        private readonly Collection $receivables,
        private readonly Collection $payables,
    ) {}

    public function collection(): Collection
    {
        $rows = collect();

        foreach ($this->receivables as $r) {
            $rows->push((object) [
                'jenis' => 'Piutang',
                'pihak' => $r->customer?->nama ?? '-',
                'ref' => $r->sale?->kode_invoice ?? '-',
                'tanggal' => $r->tanggal?->format('d/m/Y'),
                'jatuh_tempo' => $r->jatuh_tempo?->format('d/m/Y') ?? '-',
                'total' => (float) $r->total,
                'terbayar' => (float) $r->terbayar,
                'sisa' => (float) $r->sisa,
                'status' => $r->status,
            ]);
        }

        foreach ($this->payables as $p) {
            $rows->push((object) [
                'jenis' => 'Hutang',
                'pihak' => $p->pihak?->nama ?? ucfirst($p->pihak_type),
                'ref' => '-',
                'tanggal' => $p->tanggal?->format('d/m/Y'),
                'jatuh_tempo' => $p->jatuh_tempo?->format('d/m/Y') ?? '-',
                'total' => (float) $p->total,
                'terbayar' => (float) $p->terbayar,
                'sisa' => (float) $p->sisa,
                'status' => $p->status,
            ]);
        }

        return $rows;
    }

    public function headings(): array
    {
        return ['Jenis', 'Pihak', 'Referensi', 'Tanggal', 'Jatuh Tempo', 'Total', 'Terbayar', 'Sisa', 'Status'];
    }

    public function map(mixed $row): array
    {
        return [$row->jenis, $row->pihak, $row->ref, $row->tanggal, $row->jatuh_tempo, $row->total, $row->terbayar, $row->sisa, $row->status];
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [1 => ['font' => ['bold' => true]]];
    }

    public function title(): string
    {
        return 'Utang Piutang';
    }
}
