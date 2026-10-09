<?php

namespace App\Services;

use App\Models\KrosokStockMovement;

class StockKrosokService
{
    public function getCurrentStock(): float
    {
        $lastMovement = KrosokStockMovement::orderByDesc('id')->first();

        return $lastMovement ? (float) $lastMovement->saldo_kg : 0;
    }

    public function addStock(
        string $refType,
        int $refId,
        float $qtyKg,
        string $keterangan,
        string $tanggal
    ): KrosokStockMovement {
        $currentStock = $this->getCurrentStock();
        $newStock = $currentStock + $qtyKg;

        return KrosokStockMovement::create([
            'tanggal' => $tanggal,
            'tipe' => 'masuk',
            'keterangan' => $keterangan,
            'ref_type' => $refType,
            'ref_id' => $refId,
            'qty_kg_masuk' => $qtyKg,
            'qty_kg_keluar' => 0,
            'saldo_kg' => $newStock,
            'user_id' => auth()->id(),
        ]);
    }

    public function reduceStock(
        string $refType,
        int $refId,
        float $qtyKg,
        string $keterangan,
        string $tanggal
    ): KrosokStockMovement {
        $currentStock = $this->getCurrentStock();

        if ($currentStock < $qtyKg) {
            throw new \Exception("Stok krosok tidak mencukupi. Stok saat ini: {$currentStock} kg");
        }

        $newStock = $currentStock - $qtyKg;

        return KrosokStockMovement::create([
            'tanggal' => $tanggal,
            'tipe' => 'keluar',
            'keterangan' => $keterangan,
            'ref_type' => $refType,
            'ref_id' => $refId,
            'qty_kg_masuk' => 0,
            'qty_kg_keluar' => $qtyKg,
            'saldo_kg' => $newStock,
            'user_id' => auth()->id(),
        ]);
    }

    public function getStockMovements(?string $startDate = null, ?string $endDate = null)
    {
        $query = KrosokStockMovement::query()
            ->with('user')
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
}
