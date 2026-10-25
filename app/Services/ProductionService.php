<?php

namespace App\Services;

use App\Models\KrosokHarvest;
use App\Models\KrosokPurchase;
use App\Models\Product;
use App\Models\Production;
use App\Models\ProductionKrosokItem;
use App\Models\ProductionOutput;
use Illuminate\Support\Facades\DB;

class ProductionService
{
    public function __construct(
        protected StockKrosokService $stockKrosokService,
        protected StockProductService $stockProductService,
        protected CodeGeneratorService $codeGenerator,
        protected ProductCatalogService $catalog
    ) {}

    /**
     * Simplified daily production entry: a single krosok quantity plus
     * kotak/halus outputs. Krosok sources are auto-allocated FIFO.
     */
    public function createSimpleProduction(array $data): Production
    {
        return $this->codeGenerator->withRetry(fn () => DB::transaction(function () use ($data) {
            $kodeBatch = $this->codeGenerator->generateBatchCode();

            $production = Production::create([
                'kode_batch' => $kodeBatch,
                'tanggal_produksi' => $data['tanggal_produksi'],
                'total_kg_pakai' => (float) ($data['total_kg_pakai'] ?? 0),
                'hasil_kotak_pcs' => (int) ($data['hasil_kotak_pcs'] ?? 0),
                'hasil_halus_ball' => (int) ($data['hasil_halus_ball'] ?? 0),
                'hasil_zak' => (int) ($data['hasil_zak'] ?? 0),
                'susut_kg' => $data['susut_kg'] ?? 0,
                'keterangan' => $data['keterangan'] ?? null,
                'user_id' => auth()->id(),
            ]);

            $this->applySimpleProductionEffects($production);

            return $production->load(['krosokItems', 'outputs.product', 'user']);
        }));
    }

    public function updateSimpleProduction(Production $production, array $data): Production
    {
        return DB::transaction(function () use ($production, $data) {
            $this->reverseProduction($production);

            $production->update([
                'tanggal_produksi' => $data['tanggal_produksi'],
                'total_kg_pakai' => (float) ($data['total_kg_pakai'] ?? 0),
                'hasil_kotak_pcs' => (int) ($data['hasil_kotak_pcs'] ?? 0),
                'hasil_halus_ball' => (int) ($data['hasil_halus_ball'] ?? 0),
                'hasil_zak' => (int) ($data['hasil_zak'] ?? 0),
                'keterangan' => $data['keterangan'] ?? null,
            ]);

            $this->applySimpleProductionEffects($production);

            return $production->fresh(['krosokItems', 'outputs.product', 'user']);
        });
    }

    public function deleteProduction(Production $production): void
    {
        DB::transaction(function () use ($production) {
            $this->reverseProduction($production);
            $production->delete();
        });
    }

    private function applySimpleProductionEffects(Production $production): void
    {
        $totalKgPakai = (float) $production->total_kg_pakai;
        $hasilKotak = (int) $production->hasil_kotak_pcs;
        $hasilHalus = (int) $production->hasil_halus_ball;
        $tanggal = $production->tanggal_produksi->format('Y-m-d');
        $kodeBatch = $production->kode_batch;

        if ($totalKgPakai > 0) {
            $currentStock = $this->stockKrosokService->getCurrentStock();
            if ($currentStock < $totalKgPakai) {
                throw new \Exception("Stok krosok tidak mencukupi. Stok saat ini: {$currentStock} kg, dibutuhkan: {$totalKgPakai} kg");
            }

            $this->allocateKrosokSources($production, $totalKgPakai);

            $this->stockKrosokService->reduceStock(
                'production',
                $production->id,
                $totalKgPakai,
                "Produksi {$kodeBatch}",
                $tanggal
            );
        }

        if ($hasilKotak > 0) {
            $this->addOutput($production, $this->catalog->kotak(), $hasilKotak, $tanggal, $kodeBatch);
        }

        if ($hasilHalus > 0) {
            $this->addOutput($production, $this->catalog->halus(), $hasilHalus, $tanggal, $kodeBatch);
        }
    }

    /**
     * Batalkan efek produksi: kembalikan krosok, tarik stok produk jadi,
     * hapus traceability sumber dan output.
     */
    private function reverseProduction(Production $production): void
    {
        $production->loadMissing(['krosokItems', 'outputs']);
        $tanggal = $production->tanggal_produksi->format('Y-m-d');

        foreach ($production->outputs as $output) {
            $currentStock = $this->stockProductService->getCurrentStock($output->product_id);
            if ($currentStock < $output->qty) {
                throw new \Exception('Data produksi tidak bisa diubah/dihapus karena hasil produksinya sudah terjual.');
            }

            $this->stockProductService->reduceStock(
                $output->product_id,
                'production',
                $production->id,
                $output->qty,
                "Koreksi produksi {$production->kode_batch}",
                $tanggal
            );
        }

        if ($production->total_kg_pakai > 0) {
            $this->stockKrosokService->addStock(
                'production',
                $production->id,
                (float) $production->total_kg_pakai,
                "Koreksi produksi {$production->kode_batch}",
                $tanggal
            );
        }

        $production->krosokItems()->delete();
        $production->outputs()->delete();
    }

    private function allocateKrosokSources(Production $production, float $totalKg): void
    {
        $remaining = $totalKg;

        foreach ($this->getAvailableKrosokSources() as $source) {
            if ($remaining <= 0) {
                break;
            }

            $ambil = min($remaining, (float) $source['qty_tersedia']);

            ProductionKrosokItem::create([
                'production_id' => $production->id,
                'source_type' => $source['source_type'],
                'source_id' => $source['source_id'],
                'qty_kg_dipakai' => $ambil,
            ]);

            $remaining -= $ambil;
        }
    }

    private function addOutput(Production $production, Product $product, int $qty, string $tanggal, string $kodeBatch): void
    {
        ProductionOutput::create([
            'production_id' => $production->id,
            'product_id' => $product->id,
            'qty' => $qty,
            'harga_pokok_per_unit' => 0,
        ]);

        $this->stockProductService->addStock(
            $product->id,
            'production',
            $production->id,
            $qty,
            "Hasil produksi {$kodeBatch}",
            $tanggal
        );
    }

    public function createProduction(array $data): Production
    {
        return $this->codeGenerator->withRetry(fn () => DB::transaction(function () use ($data) {
            // 1. Generate kode batch
            $kodeBatch = $this->codeGenerator->generateBatchCode();

            // 2. Validasi total kg yang dipakai
            $totalKgPakai = collect($data['krosok_items'])->sum('qty_kg_dipakai');

            // 3. Cek stok krosok cukup
            $currentStock = $this->stockKrosokService->getCurrentStock();
            if ($currentStock < $totalKgPakai) {
                throw new \Exception("Stok krosok tidak mencukupi. Stok saat ini: {$currentStock} kg, dibutuhkan: {$totalKgPakai} kg");
            }

            // 4. Buat production header
            $production = Production::create([
                'kode_batch' => $kodeBatch,
                'tanggal_produksi' => $data['tanggal_produksi'],
                'total_kg_pakai' => $totalKgPakai,
                'hasil_kotak_pcs' => $data['hasil_kotak_pcs'] ?? 0,
                'hasil_halus_ball' => $data['hasil_halus_ball'] ?? 0,
                'hasil_zak' => $data['hasil_zak'] ?? 0,
                'susut_kg' => $data['susut_kg'] ?? 0,
                'keterangan' => $data['keterangan'] ?? null,
                'user_id' => auth()->id(),
            ]);

            // 5. Simpan traceability sumber krosok
            foreach ($data['krosok_items'] as $item) {
                ProductionKrosokItem::create([
                    'production_id' => $production->id,
                    'source_type' => $item['source_type'], // harvest atau purchase
                    'source_id' => $item['source_id'],
                    'qty_kg_dipakai' => $item['qty_kg_dipakai'],
                ]);
            }

            // 6. Kurangi stok krosok
            $this->stockKrosokService->reduceStock(
                'production',
                $production->id,
                $totalKgPakai,
                "Produksi {$kodeBatch}",
                $data['tanggal_produksi']
            );

            // 7. Simpan output produk & tambah stok produk jadi
            if (! empty($data['outputs'])) {
                foreach ($data['outputs'] as $output) {
                    // Simpan production output
                    ProductionOutput::create([
                        'production_id' => $production->id,
                        'product_id' => $output['product_id'],
                        'qty' => $output['qty'],
                        'harga_pokok_per_unit' => $output['harga_pokok_per_unit'] ?? 0,
                    ]);

                    // Tambah stok produk jadi
                    $this->stockProductService->addStock(
                        $output['product_id'],
                        'production',
                        $production->id,
                        $output['qty'],
                        "Hasil produksi {$kodeBatch}",
                        $data['tanggal_produksi']
                    );
                }
            }

            return $production->load(['krosokItems', 'outputs.product', 'user']);
        }));
    }

    public function getAvailableKrosokSources()
    {
        // Ambil harvest & purchase yang masih punya saldo (belum habis dipakai)
        $harvests = KrosokHarvest::with('petani')
            ->where('qty_kg', '>', 0)
            ->orderByDesc('tanggal')
            ->get()
            ->map(function ($h) {
                $used = $h->productionKrosokItems()->sum('qty_kg_dipakai');
                $available = $h->qty_kg - $used;

                return [
                    'source_type' => 'harvest',
                    'source_id' => $h->id,
                    'label' => "Panen {$h->petani->nama} - {$h->tanggal->format('d/m/Y')}",
                    'qty_awal' => $h->qty_kg,
                    'qty_terpakai' => $used,
                    'qty_tersedia' => $available,
                ];
            })
            ->filter(fn ($item) => $item['qty_tersedia'] > 0);

        $purchases = KrosokPurchase::with('supplier')
            ->where('qty_kg', '>', 0)
            ->orderByDesc('tanggal')
            ->get()
            ->map(function ($p) {
                $items = ProductionKrosokItem::where('source_type', 'purchase')
                    ->where('source_id', $p->id)
                    ->sum('qty_kg_dipakai');
                $available = $p->qty_kg - $items;

                return [
                    'source_type' => 'purchase',
                    'source_id' => $p->id,
                    'label' => "Beli {$p->supplier->nama} - {$p->tanggal->format('d/m/Y')}",
                    'qty_awal' => $p->qty_kg,
                    'qty_terpakai' => $items,
                    'qty_tersedia' => $available,
                ];
            })
            ->filter(fn ($item) => $item['qty_tersedia'] > 0);

        return $harvests->merge($purchases)->sortByDesc('qty_tersedia')->values();
    }
}
