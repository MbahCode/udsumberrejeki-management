<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Petani;
use App\Models\Product;
use App\Models\Production;
use App\Models\Sale;
use App\Models\Supplier;

class CodeGeneratorService
{
    public function generatePetaniCode(): string
    {
        $yearMonth = now()->format('Ym');
        $lastPetani = Petani::where('kode', 'like', "PTN-{$yearMonth}-%")
            ->orderByDesc('id')
            ->first();

        if ($lastPetani) {
            $lastNumber = (int) substr($lastPetani->kode, -3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return sprintf('PTN-%s-%03d', $yearMonth, $newNumber);
    }

    public function generateSupplierCode(): string
    {
        $lastSupplier = Supplier::orderByDesc('id')->first();
        $newNumber = $lastSupplier ? ((int) substr($lastSupplier->kode, -3)) + 1 : 1;

        return sprintf('SUP-%03d', $newNumber);
    }

    public function generateCustomerCode(): string
    {
        $lastCustomer = Customer::orderByDesc('id')->first();
        $newNumber = $lastCustomer ? ((int) substr($lastCustomer->kode, -3)) + 1 : 1;

        return sprintf('CUST-%03d', $newNumber);
    }

    public function generateProductCode(): string
    {
        $lastProduct = Product::orderByDesc('id')->first();
        $newNumber = $lastProduct ? ((int) substr($lastProduct->kode, -3)) + 1 : 1;

        return sprintf('PROD-%03d', $newNumber);
    }

    public function generateInvoiceCode(): string
    {
        $dateCode = now()->format('Ymd');
        $lastSale = Sale::where('kode_invoice', 'like', "INV-{$dateCode}-%")
            ->orderByDesc('id')
            ->first();

        if ($lastSale) {
            $lastNumber = (int) substr($lastSale->kode_invoice, -3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return sprintf('INV-%s-%03d', $dateCode, $newNumber);
    }

    public function generateBatchCode(): string
    {
        $dateCode = now()->format('Ymd');
        $lastProduction = Production::where('kode_batch', 'like', "BATCH-{$dateCode}-%")
            ->orderByDesc('id')
            ->first();

        if ($lastProduction) {
            $lastNumber = (int) substr($lastProduction->kode_batch, -3);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return sprintf('BATCH-%s-%03d', $dateCode, $newNumber);
    }
}
