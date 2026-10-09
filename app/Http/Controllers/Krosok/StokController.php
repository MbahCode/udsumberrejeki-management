<?php

namespace App\Http\Controllers\Krosok;

use App\Http\Controllers\Controller;
use App\Models\KrosokStockMovement;
use App\Services\ProductCatalogService;
use App\Services\StockKrosokService;
use App\Services\StockProductService;
use Illuminate\Http\Request;

class StokController extends Controller
{
    public function __construct(
        protected StockKrosokService $stockService,
        protected StockProductService $stockProductService,
        protected ProductCatalogService $catalog
    ) {}

    public function index(Request $request)
    {
        $stokKrosok = $this->stockService->getCurrentStock();

        $kotak = $this->catalog->kotak();
        $halus = $this->catalog->halus();

        $stokKotak = $this->stockProductService->getCurrentStock($kotak->id);
        $stokHalus = $this->stockProductService->getCurrentStock($halus->id);

        $movements = KrosokStockMovement::query()
            ->with('user')
            ->when($request->filled('tanggal_dari'), fn ($q) => $q->whereDate('tanggal', '>=', $request->tanggal_dari))
            ->when($request->filled('tanggal_sampai'), fn ($q) => $q->whereDate('tanggal', '<=', $request->tanggal_sampai))
            ->when($request->filled('search'), function ($q) use ($request) {
                $search = trim((string) $request->search);

                $q->where(function ($sub) use ($search) {
                    $sub->where('keterangan', 'like', "%{$search}%")
                        ->orWhere('tipe', 'like', "%{$search}%");

                    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $search)) {
                        $sub->orWhereDate('tanggal', $search);
                    }
                });
            })
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('krosok.stok.index', compact(
            'stokKrosok',
            'stokKotak',
            'stokHalus',
            'kotak',
            'halus',
            'movements'
        ));
    }
}
