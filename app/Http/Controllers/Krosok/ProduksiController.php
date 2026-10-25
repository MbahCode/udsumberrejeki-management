<?php

namespace App\Http\Controllers\Krosok;

use App\Http\Controllers\Controller;
use App\Models\Production;
use App\Services\ProductionService;
use App\Services\StockKrosokService;
use Illuminate\Http\Request;

class ProduksiController extends Controller
{
    public function __construct(
        protected ProductionService $productionService,
        protected StockKrosokService $stockService
    ) {}

    public function index(Request $request)
    {
        $query = Production::with(['user', 'krosokItems', 'outputs.product']);

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_produksi', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_produksi', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('kode_batch', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%");

                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $search)) {
                    $q->orWhereDate('tanggal_produksi', $search);
                }
            });
        }

        $totalKotak = (clone $query)->sum('hasil_kotak_pcs');
        $totalHalus = (clone $query)->sum('hasil_halus_ball');
        $totalKrosok = (clone $query)->sum('total_kg_pakai');

        $productions = $query->latest('tanggal_produksi')->latest('id')->paginate(10)->withQueryString();

        return view('krosok.produksi.index', compact('productions', 'totalKotak', 'totalHalus', 'totalKrosok'));
    }

    public function create()
    {
        $stokKrosok = $this->stockService->getCurrentStock();

        return view('krosok.produksi.create', compact('stokKrosok'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_produksi' => 'required|date',
            'hasil_kotak_pcs' => 'nullable|integer|min:0',
            'hasil_halus_ball' => 'nullable|integer|min:0',
            'hasil_zak' => 'nullable|integer|min:0',
            'total_kg_pakai' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        if (empty($validated['hasil_kotak_pcs']) && empty($validated['hasil_halus_ball']) && empty($validated['hasil_zak'])) {
            return back()->withInput()
                ->with('error', 'Isi minimal salah satu hasil produksi (zak, kotak, atau halus).');
        }

        try {
            $this->productionService->createSimpleProduction($validated);

            return redirect()->route('krosok.produksi.index')
                ->with('success', 'Data produksi berhasil disimpan');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function show(Production $produksi)
    {
        $produksi->load(['user', 'krosokItems', 'outputs.product']);

        return view('krosok.produksi.show', compact('produksi'));
    }

    public function edit(Production $produksi)
    {
        $stokKrosok = $this->stockService->getCurrentStock();

        return view('krosok.produksi.edit', compact('produksi', 'stokKrosok'));
    }

    public function update(Request $request, Production $produksi)
    {
        $validated = $request->validate([
            'tanggal_produksi' => 'required|date',
            'hasil_kotak_pcs' => 'nullable|integer|min:0',
            'hasil_halus_ball' => 'nullable|integer|min:0',
            'hasil_zak' => 'nullable|integer|min:0',
            'total_kg_pakai' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string',
        ]);

        if (empty($validated['hasil_kotak_pcs']) && empty($validated['hasil_halus_ball']) && empty($validated['hasil_zak'])) {
            return back()->withInput()
                ->with('error', 'Isi minimal salah satu hasil produksi (zak, kotak, atau halus).');
        }

        try {
            $this->productionService->updateSimpleProduction($produksi, $validated);

            return redirect()->route('krosok.produksi.index')
                ->with('success', 'Data produksi berhasil diupdate');
        } catch (\Exception $e) {
            return back()->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroy(Production $produksi)
    {
        try {
            $this->productionService->deleteProduction($produksi);

            return redirect()->route('krosok.produksi.index')
                ->with('success', 'Data produksi berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
