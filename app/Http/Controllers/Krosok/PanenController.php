<?php

namespace App\Http\Controllers\Krosok;

use App\Http\Controllers\Controller;
use App\Models\CashTransaction;
use App\Models\KrosokHarvest;
use App\Models\Petani;
use App\Services\AttachmentService;
use App\Services\CodeGeneratorService;
use App\Services\FinanceService;
use App\Services\StockKrosokService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PanenController extends Controller
{
    public function __construct(
        protected StockKrosokService $stockService,
        protected FinanceService $financeService,
        protected CodeGeneratorService $codeGenerator,
        protected AttachmentService $attachmentService
    ) {}

    public function index(Request $request)
    {
        $query = KrosokHarvest::with(['petani', 'user']);

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('petani_id')) {
            $query->where('petani_id', $request->petani_id);
        }

        if ($request->filled('status_bayar')) {
            $query->where('status_bayar', $request->status_bayar);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('catatan', 'like', "%{$search}%")
                    ->orWhereHas('petani', fn ($p) => $p->where('nama', 'like', "%{$search}%"));

                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $search)) {
                    $q->orWhereDate('tanggal', $search);
                }
            });
        }

        $totalKg = (clone $query)->sum('qty_kg');
        $totalNilai = (clone $query)->sum('total_harga');

        $harvests = $query->latest('tanggal')->latest('id')->paginate(10)->withQueryString();

        return view('krosok.panen.index', compact('harvests', 'totalKg', 'totalNilai'));
    }

    public function create()
    {
        $petaniNames = Petani::orderBy('nama')->pluck('nama')->unique()->values();

        return view('krosok.panen.create', compact('petaniNames'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateHarvest($request);

        $harvest = null;

        DB::transaction(function () use (&$harvest, $validated) {
            $petaniId = $validated['petani_id'] ?? $this->resolvePetani($validated['petani_nama'])->id;

            $qtyZak = $validated['qty_zak'] ?? 0;
            $hargaPerZak = $validated['harga_per_zak'] ?? 0;

            $totalHarga = ($validated['qty_kg'] * $validated['harga_per_kg'])
                + ($qtyZak * $hargaPerZak);

            $dibayar = min($validated['dibayar'] ?? 0, $totalHarga);
            $sisa = $totalHarga - $dibayar;

            $statusBayar = match (true) {
                $sisa <= 0 => 'lunas',
                $dibayar > 0 => 'sebagian',
                default => 'belum_dibayar',
            };

            $harvest = KrosokHarvest::create([
                'petani_id' => $petaniId,
                'tanggal' => $validated['tanggal'],
                'qty_kg' => $validated['qty_kg'],
                'qty_zak' => $qtyZak,
                'harga_per_kg' => $validated['harga_per_kg'],
                'harga_per_zak' => $hargaPerZak,
                'total_harga' => $totalHarga,
                'status_bayar' => $statusBayar,
                'terbayar' => $dibayar,
                'sisa_bayar' => $sisa,
                'catatan' => $validated['catatan'] ?? null,
                'user_id' => auth()->id(),
            ]);

            $this->applyHarvestEffects($harvest, $petaniId, $totalHarga, $dibayar, $sisa, $statusBayar);
        });

        if ($harvest && ($validated['dibayar'] ?? 0) > 0 && $request->hasFile('foto_bukti')) {
            $this->attachmentService->store($harvest, 'bukti_bayar', $request->file('foto_bukti'), (int) $request->user()->id);
        }

        return redirect()->route('krosok.panen.index')
            ->with('success', 'Data panen berhasil disimpan');
    }

    public function show(KrosokHarvest $panen)
    {
        $panen->load(['petani', 'user', 'payable.payments', 'attachments']);

        return view('krosok.panen.show', compact('panen'));
    }

    public function edit(KrosokHarvest $panen)
    {
        if ($panen->payable?->payments()->exists()) {
            return redirect()->route('krosok.panen.show', $panen)
                ->with('error', 'Panen yang sudah memiliki pembayaran tidak bisa diubah.');
        }

        $petaniNames = Petani::orderBy('nama')->pluck('nama')->unique()->values();

        $panen->load('attachments');

        return view('krosok.panen.edit', compact('panen', 'petaniNames'));
    }

    public function update(Request $request, KrosokHarvest $panen)
    {
        $validated = $this->validateHarvest($request);

        if ($panen->productionKrosokItems()->exists()) {
            return back()->withInput()
                ->with('error', 'Data panen tidak bisa diubah karena sudah dipakai untuk produksi');
        }

        if ($panen->payable?->payments()->exists()) {
            return back()->withInput()
                ->with('error', 'Data panen yang sudah memiliki pembayaran tidak bisa diubah.');
        }

        DB::transaction(function () use ($panen, $validated) {
            $this->reverseHarvest($panen);

            $petaniId = $validated['petani_id'] ?? $this->resolvePetani($validated['petani_nama'])->id;
            $qtyZak = $validated['qty_zak'] ?? 0;
            $hargaPerZak = $validated['harga_per_zak'] ?? 0;

            $totalHarga = ($validated['qty_kg'] * $validated['harga_per_kg']) + ($qtyZak * $hargaPerZak);
            $dibayar = min($validated['dibayar'] ?? 0, $totalHarga);
            $sisa = $totalHarga - $dibayar;

            $statusBayar = match (true) {
                $sisa <= 0 => 'lunas',
                $dibayar > 0 => 'sebagian',
                default => 'belum_dibayar',
            };

            $panen->update([
                'petani_id' => $petaniId,
                'tanggal' => $validated['tanggal'],
                'qty_kg' => $validated['qty_kg'],
                'qty_zak' => $qtyZak,
                'harga_per_kg' => $validated['harga_per_kg'],
                'harga_per_zak' => $hargaPerZak,
                'total_harga' => $totalHarga,
                'status_bayar' => $statusBayar,
                'terbayar' => $dibayar,
                'sisa_bayar' => $sisa,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            $this->applyHarvestEffects($panen, $petaniId, $totalHarga, $dibayar, $sisa, $statusBayar);
        });

        if ($request->hasFile('foto_bukti')) {
            $this->attachmentService->store($panen, 'bukti_bayar', $request->file('foto_bukti'), (int) $request->user()->id);
        }

        return redirect()->route('krosok.panen.index')
            ->with('success', 'Data panen berhasil diupdate');
    }

    public function destroy(KrosokHarvest $panen)
    {
        if ($panen->productionKrosokItems()->exists()) {
            return back()->with('error', 'Data panen tidak bisa dihapus karena sudah dipakai untuk produksi');
        }

        if ($panen->payable?->payments()->exists()) {
            return back()->with('error', 'Data panen yang sudah memiliki pembayaran tidak bisa dihapus.');
        }

        DB::transaction(function () use ($panen) {
            $this->reverseHarvest($panen);
            $this->attachmentService->deleteAll($panen);
            $panen->delete();
        });

        return redirect()->route('krosok.panen.index')
            ->with('success', 'Data panen berhasil dihapus');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateHarvest(Request $request): array
    {
        return $request->validate([
            'petani_id' => 'nullable|exists:petanis,id',
            'petani_nama' => 'required_without:petani_id|nullable|string|max:150',
            'tanggal' => 'required|date',
            'qty_kg' => 'required|numeric|min:0.01',
            'qty_zak' => 'nullable|integer|min:0',
            'harga_per_kg' => 'required|numeric|min:0',
            'harga_per_zak' => 'nullable|numeric|min:0',
            'dibayar' => 'nullable|numeric|min:0',
            'foto_bukti' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
            'catatan' => 'nullable|string',
        ]);
    }

    private function applyHarvestEffects(
        KrosokHarvest $harvest,
        int $petaniId,
        float $totalHarga,
        float $dibayar,
        float $sisa,
        string $statusBayar
    ): void {
        $this->stockService->addStock(
            'harvest',
            $harvest->id,
            (float) $harvest->qty_kg,
            "Panen dari {$harvest->petani->nama}",
            $harvest->tanggal->format('Y-m-d')
        );

        $this->financeService->createPayable(
            'krosok_harvest',
            $harvest->id,
            'petani',
            $petaniId,
            [
                'tanggal' => $harvest->tanggal->format('Y-m-d'),
                'total' => $totalHarga,
                'terbayar' => $dibayar,
                'sisa' => $sisa,
                'status' => $statusBayar === 'belum_dibayar' ? 'belum_lunas' : $statusBayar,
            ]
        );

        if ($dibayar > 0) {
            $this->financeService->createCashTransaction(
                'keluar',
                'pembelian_krosok',
                'krosok_harvest',
                $harvest->id,
                $dibayar,
                'kas',
                $harvest->tanggal->format('Y-m-d'),
                "Pembayaran panen {$harvest->petani->nama}"
            );
        }
    }

    /**
     * Batalkan efek panen: kembalikan krosok, hapus kas dan hutang.
     */
    private function reverseHarvest(KrosokHarvest $harvest): void
    {
        $harvest->loadMissing('payable');

        $this->stockService->reduceStock(
            'harvest',
            $harvest->id,
            (float) $harvest->qty_kg,
            "Koreksi panen {$harvest->petani?->nama}",
            $harvest->tanggal->format('Y-m-d')
        );

        CashTransaction::where('sumber_ref', 'krosok_harvest')
            ->where('sumber_id', $harvest->id)
            ->delete();

        if ($harvest->payable) {
            $harvest->payable->delete();
        }
    }

    private function resolvePetani(string $nama): Petani
    {
        $nama = trim($nama);

        return Petani::where('nama', $nama)->first()
            ?? Petani::create([
                'kode' => $this->codeGenerator->generatePetaniCode(),
                'nama' => $nama,
                'status' => 'aktif',
            ]);
    }
}
