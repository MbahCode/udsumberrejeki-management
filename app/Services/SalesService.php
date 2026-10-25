<?php

namespace App\Services;

use App\Models\CashTransaction;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;

class SalesService
{
    public function __construct(
        protected StockProductService $stockProductService,
        protected CodeGeneratorService $codeGenerator,
        protected FinanceService $financeService,
        protected AttachmentService $attachmentService
    ) {}

    public function createSale(array $data): Sale
    {
        return $this->codeGenerator->withRetry(fn () => DB::transaction(function () use ($data) {
            $kodeInvoice = $this->codeGenerator->generateInvoiceCode();
            $totals = $this->calculateTotals($data);

            $sale = $this->createHeader($data, $kodeInvoice, $totals);

            $this->persistItems($sale, $data, $kodeInvoice);
            $this->syncFinance($sale, $data, $totals);

            return $sale->load(['customer', 'items.product', 'receivable']);
        }));
    }

    public function updateSale(Sale $sale, array $data): Sale
    {
        return DB::transaction(function () use ($sale, $data) {
            if ($this->hasPayments($sale)) {
                throw new \Exception('Penjualan yang sudah memiliki pembayaran tidak bisa diubah. Hapus pembayaran terlebih dahulu.');
            }

            // Reverse efek lama (stok, piutang, kas) lalu simpan ulang.
            $this->reverseSale($sale);

            $totals = $this->calculateTotals($data);

            $sale->update([
                'tanggal' => $data['tanggal'],
                'customer_id' => $data['customer_id'],
                'sales_user_id' => $data['sales_user_id'] ?? $sale->sales_user_id,
                'subtotal' => $totals['subtotal'],
                'diskon' => $totals['diskon'],
                'total' => $totals['total'],
                'metode_bayar' => $data['metode_bayar'],
                'dp_jumlah' => $totals['dpJumlah'],
                'sisa_bayar' => $totals['sisaBayar'],
                'status_bayar' => $totals['statusBayar'],
                'jatuh_tempo' => $data['jatuh_tempo'] ?? null,
                'catatan' => $data['catatan'] ?? null,
            ]);

            $this->persistItems($sale, $data, $sale->kode_invoice);
            $this->syncFinance($sale, $data, $totals);

            return $sale->fresh(['customer', 'items.product', 'receivable']);
        });
    }

    public function deleteSale(Sale $sale): void
    {
        DB::transaction(function () use ($sale) {
            if ($this->hasPayments($sale)) {
                throw new \Exception('Penjualan yang sudah memiliki pembayaran tidak bisa dihapus. Hapus pembayaran terlebih dahulu.');
            }

            $this->reverseSale($sale);
            $this->attachmentService->deleteAll($sale);
            $sale->delete();
        });
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{subtotal: float, diskon: float, total: float, dpJumlah: float, sisaBayar: float, statusBayar: string}
     */
    private function calculateTotals(array $data): array
    {
        $subtotal = 0.0;
        foreach ($data['items'] as $item) {
            $subtotal += ((float) $item['qty'] * (float) $item['harga_jual']) - (float) ($item['diskon_item'] ?? 0);
        }

        $diskon = (float) ($data['diskon'] ?? 0);
        $total = max($subtotal - $diskon, 0);

        $dpJumlah = 0.0;
        $sisaBayar = 0.0;
        $statusBayar = 'lunas';

        if ($data['metode_bayar'] === 'utang') {
            $sisaBayar = $total;
            $statusBayar = 'belum_lunas';
        } elseif ($data['metode_bayar'] === 'campuran') {
            $dpJumlah = min((float) ($data['dp_jumlah'] ?? 0), $total);
            $sisaBayar = $total - $dpJumlah;
            $statusBayar = $sisaBayar > 0 ? 'sebagian' : 'lunas';
        }

        return [
            'subtotal' => $subtotal,
            'diskon' => $diskon,
            'total' => $total,
            'dpJumlah' => $dpJumlah,
            'sisaBayar' => $sisaBayar,
            'statusBayar' => $statusBayar,
        ];
    }

    private function createHeader(array $data, string $kodeInvoice, array $totals): Sale
    {
        return Sale::create([
            'kode_invoice' => $kodeInvoice,
            'tanggal' => $data['tanggal'],
            'customer_id' => $data['customer_id'],
            'sales_user_id' => $data['sales_user_id'] ?? null,
            'subtotal' => $totals['subtotal'],
            'diskon' => $totals['diskon'],
            'total' => $totals['total'],
            'metode_bayar' => $data['metode_bayar'],
            'dp_jumlah' => $totals['dpJumlah'],
            'sisa_bayar' => $totals['sisaBayar'],
            'status_bayar' => $totals['statusBayar'],
            'jatuh_tempo' => $data['jatuh_tempo'] ?? null,
            'catatan' => $data['catatan'] ?? null,
            'user_id' => auth()->id(),
        ]);
    }

    private function persistItems(Sale $sale, array $data, string $kodeInvoice): void
    {
        foreach ($data['items'] as $item) {
            $currentStock = $this->stockProductService->getCurrentStock($item['product_id']);
            if ($currentStock < $item['qty']) {
                throw new \Exception("Stok produk tidak mencukupi untuk product_id: {$item['product_id']}");
            }

            $itemSubtotal = ((float) $item['qty'] * (float) $item['harga_jual']) - (float) ($item['diskon_item'] ?? 0);

            SaleItem::create([
                'sale_id' => $sale->id,
                'product_id' => $item['product_id'],
                'qty' => $item['qty'],
                'harga_jual' => $item['harga_jual'],
                'diskon_item' => $item['diskon_item'] ?? 0,
                'subtotal' => $itemSubtotal,
            ]);

            $this->stockProductService->reduceStock(
                $item['product_id'],
                'sale',
                $sale->id,
                $item['qty'],
                "Penjualan {$kodeInvoice}",
                $data['tanggal']
            );
        }
    }

    private function syncFinance(Sale $sale, array $data, array $totals): void
    {
        if ($totals['sisaBayar'] > 0) {
            $this->financeService->createReceivable($sale);
        }

        if ($data['metode_bayar'] === 'tunai' && $totals['total'] > 0) {
            $this->financeService->createCashTransaction(
                'masuk',
                'penjualan_tunai',
                'sale',
                $sale->id,
                $totals['total'],
                'kas',
                $data['tanggal'],
                "Penjualan tunai {$sale->kode_invoice}"
            );
        } elseif ($data['metode_bayar'] === 'transfer' && $totals['total'] > 0) {
            $this->financeService->createCashTransaction(
                'masuk',
                'penjualan_transfer',
                'sale',
                $sale->id,
                $totals['total'],
                'bank',
                $data['tanggal'],
                "Penjualan transfer {$sale->kode_invoice}"
            );
        } elseif ($data['metode_bayar'] === 'campuran' && $totals['dpJumlah'] > 0) {
            $rekening = $data['dp_rekening'] ?? 'kas';
            $kategori = $rekening === 'kas' ? 'penjualan_tunai' : 'penjualan_transfer';

            $this->financeService->createCashTransaction(
                'masuk',
                $kategori,
                'sale',
                $sale->id,
                $totals['dpJumlah'],
                $rekening,
                $data['tanggal'],
                "DP penjualan {$sale->kode_invoice}"
            );
        }
    }

    /**
     * Batalkan efek penjualan: kembalikan stok, hapus kas dan piutang.
     */
    private function reverseSale(Sale $sale): void
    {
        $sale->loadMissing('items', 'receivable');

        foreach ($sale->items as $item) {
            $this->stockProductService->addStock(
                $item->product_id,
                'sale',
                $sale->id,
                $item->qty,
                "Pembatalan penjualan {$sale->kode_invoice}",
                $sale->tanggal->format('Y-m-d')
            );
        }

        CashTransaction::where('sumber_ref', 'sale')
            ->where('sumber_id', $sale->id)
            ->delete();

        if ($sale->receivable) {
            $sale->receivable->delete();
        }

        $sale->items()->delete();
    }

    private function hasPayments(Sale $sale): bool
    {
        return (bool) $sale->receivable?->payments()->exists();
    }
}
