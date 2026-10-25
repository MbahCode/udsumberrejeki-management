<?php

namespace App\Http\Controllers\Krosok;

use App\Http\Controllers\Controller;
use App\Models\CashTransaction;
use App\Models\KrosokPurchase;
use App\Models\ProductionKrosokItem;
use App\Models\Supplier;
use App\Services\AttachmentService;
use App\Services\FinanceService;
use App\Services\StockKrosokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembelianController extends Controller
{
    public function __construct(
        protected StockKrosokService $stockService,
        protected FinanceService $financeService,
        protected AttachmentService $attachmentService
    ) {}

    public function index(Request $request)
    {
        $query = KrosokPurchase::with(['supplier', 'user']);

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->filled('status_bayar')) {
            $query->where('status_bayar', $request->status_bayar);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('no_nota', 'like', "%{$search}%")
                    ->orWhereHas('supplier', fn ($s) => $s->where('nama', 'like', "%{$search}%"));

                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $search)) {
                    $q->orWhereDate('tanggal', $search);
                }
            });
        }

        $purchases = $query->latest('tanggal')->latest('id')->paginate(10)->withQueryString();
        $suppliers = Supplier::where('status', 'aktif')->orderBy('nama')->get();

        return view('krosok.pembelian.index', compact('purchases', 'suppliers'));
    }

    public function create()
    {
        $suppliers = Supplier::where('status', 'aktif')->orderBy('nama')->get();

        return view('krosok.pembelian.create', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePurchase($request);

        DB::transaction(function () use ($validated) {
            $totalHarga = ($validated['qty_kg'] * $validated['harga_per_kg']) +
                ($validated['qty_zak'] * $validated['harga_per_zak']);

            $statusBayar = $validated['metode_bayar'] === 'utang' ? 'belum_dibayar' : 'lunas';
            $terbayar = $validated['metode_bayar'] === 'utang' ? 0 : $totalHarga;
            $sisaBayar = $totalHarga - $terbayar;

            $purchase = KrosokPurchase::create([
                'supplier_id' => $validated['supplier_id'],
                'tanggal' => $validated['tanggal'],
                'no_nota' => $validated['no_nota'] ?? null,
                'qty_kg' => $validated['qty_kg'],
                'qty_zak' => $validated['qty_zak'],
                'harga_per_kg' => $validated['harga_per_kg'],
                'harga_per_zak' => $validated['harga_per_zak'],
                'total_harga' => $totalHarga,
                'metode_bayar' => $validated['metode_bayar'],
                'status_bayar' => $statusBayar,
                'terbayar' => $terbayar,
                'sisa_bayar' => $sisaBayar,
                'jatuh_tempo' => $validated['jatuh_tempo'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
                'user_id' => auth()->id(),
            ]);

            $this->applyPurchaseEffects($purchase, $validated, $totalHarga, $statusBayar);
        });

        return redirect()->route('krosok.pembelian.index')
            ->with('success', 'Data pembelian berhasil disimpan');
    }

    public function show(KrosokPurchase $pembelian)
    {
        $pembelian->load(['supplier', 'user', 'payable.payments']);

        return view('krosok.pembelian.show', compact('pembelian'));
    }

    public function edit(KrosokPurchase $pembelian)
    {
        if ($pembelian->payable?->payments()->exists()) {
            return redirect()->route('krosok.pembelian.show', $pembelian)
                ->with('error', 'Pembelian yang sudah memiliki pembayaran tidak bisa diubah.');
        }

        $suppliers = Supplier::where('status', 'aktif')->orderBy('nama')->get();

        return view('krosok.pembelian.edit', compact('pembelian', 'suppliers'));
    }

    public function update(Request $request, KrosokPurchase $pembelian)
    {
        $validated = $this->validatePurchase($request);

        if ($this->isUsedInProduction($pembelian)) {
            return back()->withInput()
                ->with('error', 'Data pembelian tidak bisa diubah karena sudah dipakai untuk produksi');
        }

        if ($pembelian->payable?->payments()->exists()) {
            return back()->withInput()
                ->with('error', 'Data pembelian yang sudah memiliki pembayaran tidak bisa diubah.');
        }

        DB::transaction(function () use ($pembelian, $validated) {
            $this->reversePurchase($pembelian);

            $totalHarga = ($validated['qty_kg'] * $validated['harga_per_kg']) +
                ($validated['qty_zak'] * $validated['harga_per_zak']);

            $statusBayar = $validated['metode_bayar'] === 'utang' ? 'belum_dibayar' : 'lunas';
            $terbayar = $validated['metode_bayar'] === 'utang' ? 0 : $totalHarga;
            $sisaBayar = $totalHarga - $terbayar;

            $pembelian->update([
                'supplier_id' => $validated['supplier_id'],
                'tanggal' => $validated['tanggal'],
                'no_nota' => $validated['no_nota'] ?? null,
                'qty_kg' => $validated['qty_kg'],
                'qty_zak' => $validated['qty_zak'],
                'harga_per_kg' => $validated['harga_per_kg'],
                'harga_per_zak' => $validated['harga_per_zak'],
                'total_harga' => $totalHarga,
                'metode_bayar' => $validated['metode_bayar'],
                'status_bayar' => $statusBayar,
                'terbayar' => $terbayar,
                'sisa_bayar' => $sisaBayar,
                'jatuh_tempo' => $validated['jatuh_tempo'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $this->applyPurchaseEffects($pembelian, $validated, $totalHarga, $statusBayar);
        });

        return redirect()->route('krosok.pembelian.index')
            ->with('success', 'Data pembelian berhasil diupdate');
    }

    public function destroy(KrosokPurchase $pembelian)
    {
        if ($this->isUsedInProduction($pembelian)) {
            return back()->with('error', 'Data pembelian tidak bisa dihapus karena sudah dipakai untuk produksi');
        }

        if ($pembelian->payable?->payments()->exists()) {
            return back()->with('error', 'Data pembelian yang sudah memiliki pembayaran tidak bisa dihapus.');
        }

        DB::transaction(function () use ($pembelian) {
            $this->reversePurchase($pembelian);
            $this->attachmentService->deleteAll($pembelian);
            $pembelian->delete();
        });

        return redirect()->route('krosok.pembelian.index')
            ->with('success', 'Data pembelian berhasil dihapus');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePurchase(Request $request): array
    {
        return $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'tanggal' => 'required|date',
            'no_nota' => 'nullable|string|max:100',
            'qty_kg' => 'required|numeric|min:0',
            'qty_zak' => 'required|integer|min:0',
            'harga_per_kg' => 'required|numeric|min:0',
            'harga_per_zak' => 'required|numeric|min:0',
            'metode_bayar' => 'required|in:tunai,transfer,utang',
            'jatuh_tempo' => 'nullable|date',
            'catatan' => 'nullable|string',
        ]);
    }

    private function applyPurchaseEffects(
        KrosokPurchase $purchase,
        array $validated,
        float $totalHarga,
        string $statusBayar
    ): void {
        $this->stockService->addStock(
            'purchase',
            $purchase->id,
            (float) $purchase->qty_kg,
            "Pembelian dari {$purchase->supplier->nama}",
            $purchase->tanggal->format('Y-m-d')
        );

        if (in_array($validated['metode_bayar'], ['tunai', 'transfer'])) {
            $rekening = $validated['metode_bayar'] === 'tunai' ? 'kas' : 'bank';
            $this->financeService->createCashTransaction(
                'keluar',
                'pembelian_krosok',
                'krosok_purchase',
                $purchase->id,
                $totalHarga,
                $rekening,
                $purchase->tanggal->format('Y-m-d'),
                "Pembelian krosok dari {$purchase->supplier->nama}"
            );
        }

        if ($validated['metode_bayar'] === 'utang') {
            $this->financeService->createPayable(
                'krosok_purchase',
                $purchase->id,
                'supplier',
                $purchase->supplier_id,
                [
                    'tanggal' => $purchase->tanggal->format('Y-m-d'),
                    'total' => $totalHarga,
                    'terbayar' => 0,
                    'sisa' => $totalHarga,
                    'status' => 'belum_lunas',
                    'jatuh_tempo' => $purchase->jatuh_tempo?->format('Y-m-d'),
                ]
            );
        }
    }

    private function reversePurchase(KrosokPurchase $purchase): void
    {
        $purchase->loadMissing('payable');

        $this->stockService->reduceStock(
            'purchase',
            $purchase->id,
            (float) $purchase->qty_kg,
            "Koreksi pembelian dari {$purchase->supplier?->nama}",
            $purchase->tanggal->format('Y-m-d')
        );

        CashTransaction::where('sumber_ref', 'krosok_purchase')
            ->where('sumber_id', $purchase->id)
            ->delete();

        if ($purchase->payable) {
            $purchase->payable->delete();
        }
    }

    private function isUsedInProduction(KrosokPurchase $purchase): bool
    {
        return ProductionKrosokItem::where('source_type', 'purchase')
            ->where('source_id', $purchase->id)
            ->exists();
    }
}
