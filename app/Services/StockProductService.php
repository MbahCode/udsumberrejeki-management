<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductStockMovement;

class StockProductService
{
    public function getCurrentStock(int $productId): int
    {
        $lastMovement = ProductStockMovement::where('product_id', $productId)
            ->orderByDesc('id')
            ->first();

        return $lastMovement ? $lastMovement->saldo_qty : 0;
    }

    public function addStock(
        int $productId,
        string $refType,
        int $refId,
        int $qty,
        string $keterangan,
        string $tanggal
    ): ProductStockMovement {
        $currentStock = $this->getCurrentStock($productId);
        $newStock = $currentStock + $qty;

        return ProductStockMovement::create([
            'tanggal' => $tanggal,
            'product_id' => $productId,
            'tipe' => 'masuk',
            'ref_type' => $refType,
            'ref_id' => $refId,
            'qty_masuk' => $qty,
            'qty_keluar' => 0,
            'saldo_qty' => $newStock,
            'keterangan' => $keterangan,
            'user_id' => auth()->id(),
        ]);
    }

    public function reduceStock(
        int $productId,
        string $refType,
        int $refId,
        int $qty,
        string $keterangan,
        string $tanggal
    ): ProductStockMovement {
        $currentStock = $this->getCurrentStock($productId);
        $product = Product::find($productId);

        if ($currentStock < $qty) {
            throw new \Exception("Stok {$product->nama} tidak mencukupi. Stok saat ini: {$currentStock} {$product->satuan}");
        }

        $newStock = $currentStock - $qty;

        return ProductStockMovement::create([
            'tanggal' => $tanggal,
            'product_id' => $productId,
            'tipe' => 'keluar',
            'ref_type' => $refType,
            'ref_id' => $refId,
            'qty_masuk' => 0,
            'qty_keluar' => $qty,
            'saldo_qty' => $newStock,
            'keterangan' => $keterangan,
            'user_id' => auth()->id(),
        ]);
    }

    public function getStockMovements(
        int $productId,
        ?string $startDate = null,
        ?string $endDate = null
    ) {
        $query = ProductStockMovement::where('product_id', $productId)
            ->with(['product', 'user'])
            ->orderBy('tanggal')
            ->orderBy('id');

        if ($startDate) {
            $query->whereDate('tanggal', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('tanggal', '<=', $endDate);
        }

        return $query->get();
    }

    public function getAllProductStocks()
    {
        return Product::where('status', 'aktif')
            ->get()
            ->map(function ($product) {
                $stock = $this->getCurrentStock($product->id);

                return [
                    'product' => $product,
                    'current_stock' => $stock,
                    'min_stock' => $product->min_stok,
                    'is_low' => $stock <= $product->min_stok,
                ];
            });
    }
}
