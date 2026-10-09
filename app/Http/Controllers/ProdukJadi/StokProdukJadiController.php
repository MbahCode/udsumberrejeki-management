<?php

namespace App\Http\Controllers\ProdukJadi;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\StockProductService;
use Illuminate\Http\Request;

class StokProdukJadiController extends Controller
{
    public function __construct(
        protected StockProductService $stockService
    ) {}

    public function index()
    {
        $stockData = $this->stockService->getAllProductStocks();

        return view('produk-jadi.stok.index', compact('stockData'));
    }

    public function show(Product $product, Request $request)
    {
        $currentStock = $this->stockService->getCurrentStock($product->id);

        $movements = $this->stockService->getStockMovements(
            $product->id,
            $request->get('tanggal_dari'),
            $request->get('tanggal_sampai')
        );

        return view('produk-jadi.stok.show', compact('product', 'currentStock', 'movements'));
    }
}
