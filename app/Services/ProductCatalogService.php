<?php

namespace App\Services;

use App\Models\Product;

class ProductCatalogService
{
    public function kotak(): Product
    {
        return $this->resolve('kotak', 'pcs', 'PROD-KTK');
    }

    public function halus(): Product
    {
        return $this->resolve('halus', 'ball', 'PROD-HLS');
    }

    private function resolve(string $keyword, string $satuan, string $kode): Product
    {
        $product = Product::where('nama', 'like', "%{$keyword}%")->orderBy('id')->first();

        if ($product) {
            return $product;
        }

        return Product::firstOrCreate(
            ['kode' => $kode],
            [
                'nama' => 'Garam '.ucfirst($keyword),
                'satuan' => $satuan,
                'harga_jual_default' => 0,
                'min_stok' => 0,
                'status' => 'aktif',
            ]
        );
    }
}
