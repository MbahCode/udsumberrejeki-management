<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Seed the two canonical finished-goods products.
     */
    public function run(): void
    {
        Product::updateOrCreate(
            ['kode' => 'PROD-KTK'],
            [
                'nama' => 'Garam Kotak',
                'satuan' => 'pcs',
                'harga_jual_default' => 10000,
                'min_stok' => 0,
                'status' => 'aktif',
            ]
        );

        Product::updateOrCreate(
            ['kode' => 'PROD-HLS'],
            [
                'nama' => 'Garam Halus',
                'satuan' => 'ball',
                'harga_jual_default' => 25000,
                'min_stok' => 0,
                'status' => 'aktif',
            ]
        );
    }
}
