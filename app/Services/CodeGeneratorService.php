<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Petani;
use App\Models\Product;
use App\Models\Production;
use App\Models\Sale;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;

class CodeGeneratorService
{
    public function generatePetaniCode(): string
    {
        $prefix = 'PTN-'.now()->format('Ym').'-';

        return $prefix.sprintf('%03d', $this->nextNumber(Petani::class, 'kode', $prefix));
    }

    public function generateSupplierCode(): string
    {
        return 'SUP-'.sprintf('%03d', $this->nextNumber(Supplier::class, 'kode', 'SUP-'));
    }

    public function generateCustomerCode(): string
    {
        return 'CUST-'.sprintf('%03d', $this->nextNumber(Customer::class, 'kode', 'CUST-'));
    }

    public function generateProductCode(): string
    {
        return 'PROD-'.sprintf('%03d', $this->nextNumber(Product::class, 'kode', 'PROD-'));
    }

    public function generateInvoiceCode(): string
    {
        $prefix = 'INV-'.now()->format('Ymd').'-';

        return $prefix.sprintf('%03d', $this->nextNumber(Sale::class, 'kode_invoice', $prefix));
    }

    public function generateBatchCode(): string
    {
        $prefix = 'BATCH-'.now()->format('Ymd').'-';

        return $prefix.sprintf('%03d', $this->nextNumber(Production::class, 'kode_batch', $prefix));
    }

    /**
     * Jalankan sebuah operasi pembuatan record dan ulangi otomatis bila
     * terjadi benturan kode unik (mis. dua request membuat kode bersamaan).
     */
    public function withRetry(callable $callback, int $maxAttempts = 5): mixed
    {
        for ($attempt = 1; ; $attempt++) {
            try {
                return $callback();
            } catch (QueryException $e) {
                if ($attempt >= $maxAttempts || ! $this->isDuplicateEntry($e)) {
                    throw $e;
                }

                usleep(50_000 * $attempt);
            }
        }
    }

    /**
     * Nomor urut berikutnya berdasarkan nomor terbesar yang pernah dipakai,
     * termasuk record yang sudah di-soft-delete agar kode tidak dipakai ulang.
     *
     * @param  class-string<Model>  $modelClass
     */
    private function nextNumber(string $modelClass, string $column, string $prefix): int
    {
        $codes = $modelClass::withTrashed()
            ->where($column, 'like', $prefix.'%')
            ->pluck($column);

        $max = 0;
        foreach ($codes as $code) {
            if (preg_match('/(\d+)$/', (string) $code, $matches)) {
                $max = max($max, (int) $matches[1]);
            }
        }

        return $max + 1;
    }

    private function isDuplicateEntry(QueryException $e): bool
    {
        $sqlState = $e->errorInfo[0] ?? null;
        $driverCode = $e->errorInfo[1] ?? null;
        $message = $e->getMessage();

        return $sqlState === '23000'
            || $driverCode === 1062
            || str_contains($message, 'Duplicate entry')
            || str_contains($message, 'UNIQUE constraint failed');
    }
}
