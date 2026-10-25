<?php

namespace App\Http\Controllers\Penjualan;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePaymentRequest;
use App\Models\Customer;
use App\Models\Sale;
use App\Services\CodeGeneratorService;
use App\Services\FinanceService;
use App\Services\ProductCatalogService;
use App\Services\SalesService;
use App\Services\StockProductService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PenjualanController extends Controller
{
    public function __construct(
        protected SalesService $salesService,
        protected FinanceService $financeService,
        protected ProductCatalogService $catalog,
        protected StockProductService $stockProductService,
        protected CodeGeneratorService $codeGenerator
    ) {}

    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'items.product', 'user', 'receivable.payments']);

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        if ($request->filled('status_bayar')) {
            $query->where('status_bayar', $request->status_bayar);
        }

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('kode_invoice', 'like', "%{$search}%")
                    ->orWhere('catatan', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($c) => $c->where('nama', 'like', "%{$search}%"))
                    ->orWhereHas('items.product', fn ($p) => $p->where('nama', 'like', "%{$search}%"));

                if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $search)) {
                    $q->orWhereDate('tanggal', $search);
                }
            });
        }

        $totalPenjualan = (clone $query)->sum('total');
        $totalBelumLunas = (clone $query)
            ->whereIn('status_bayar', ['belum_lunas', 'sebagian'])
            ->sum('sisa_bayar');

        $sales = $query->latest('tanggal')->latest('id')->paginate(10)->withQueryString();

        return view('penjualan.index', compact('sales', 'totalPenjualan', 'totalBelumLunas'));
    }

    public function create()
    {
        $stokKotak = $this->saleStock($this->catalog->kotak()->id);
        $stokHalus = $this->saleStock($this->catalog->halus()->id);

        return view('penjualan.create', compact('stokKotak', 'stokHalus'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateSale($request);

        $customerId = $validated['customer_id'] ?? $this->resolveCustomer($validated['pembeli'])->id;
        $product = $validated['jenis'] === 'kotak' ? $this->catalog->kotak() : $this->catalog->halus();

        $subtotal = $validated['jumlah'] * $validated['harga_jual'];
        $diskon = min($validated['diskon'] ?? 0, $subtotal);
        $total = max($subtotal - $diskon, 0);

        $payment = $this->resolvePayment($validated, $total);

        try {
            $sale = $this->salesService->createSale([
                'customer_id' => $customerId,
                'sales_user_id' => auth()->id(),
                'tanggal' => $validated['tanggal'],
                'items' => [[
                    'product_id' => $product->id,
                    'qty' => $validated['jumlah'],
                    'harga_jual' => $validated['harga_jual'],
                    'diskon_item' => 0,
                ]],
                'diskon' => $diskon,
                'metode_bayar' => $payment['metode'],
                'dp_jumlah' => $payment['dibayar'],
                'dp_rekening' => $payment['rekening'],
                'jatuh_tempo' => $validated['jatuh_tempo'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            return redirect()->route('penjualan.show', $sale)
                ->with('success', "Penjualan berhasil disimpan. Invoice: {$sale->kode_invoice}");
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function edit(Sale $sale)
    {
        if ($sale->receivable?->payments()->exists()) {
            return redirect()->route('penjualan.show', $sale)
                ->with('error', 'Penjualan yang sudah memiliki pembayaran tidak bisa diubah.');
        }

        $sale->load(['customer', 'items.product']);
        $item = $sale->items->first();
        $jenis = $item && $item->product_id === $this->catalog->halus()->id ? 'halus' : 'kotak';

        $stokKotak = $this->saleStock($this->catalog->kotak()->id);
        $stokHalus = $this->saleStock($this->catalog->halus()->id);

        return view('penjualan.edit', compact('sale', 'item', 'jenis', 'stokKotak', 'stokHalus'));
    }

    public function update(Request $request, Sale $sale)
    {
        $validated = $this->validateSale($request);

        $customerId = $validated['customer_id'] ?? $this->resolveCustomer($validated['pembeli'])->id;
        $product = $validated['jenis'] === 'kotak' ? $this->catalog->kotak() : $this->catalog->halus();

        $subtotal = $validated['jumlah'] * $validated['harga_jual'];
        $diskon = min($validated['diskon'] ?? 0, $subtotal);
        $total = max($subtotal - $diskon, 0);

        $payment = $this->resolvePayment($validated, $total);

        try {
            $this->salesService->updateSale($sale, [
                'customer_id' => $customerId,
                'sales_user_id' => $sale->sales_user_id,
                'tanggal' => $validated['tanggal'],
                'items' => [[
                    'product_id' => $product->id,
                    'qty' => $validated['jumlah'],
                    'harga_jual' => $validated['harga_jual'],
                    'diskon_item' => 0,
                ]],
                'diskon' => $diskon,
                'metode_bayar' => $payment['metode'],
                'dp_jumlah' => $payment['dibayar'],
                'dp_rekening' => $payment['rekening'],
                'jatuh_tempo' => $validated['jatuh_tempo'] ?? null,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            return redirect()->route('penjualan.show', $sale)
                ->with('success', 'Data penjualan berhasil diupdate.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'items.product', 'receivable.payments', 'user']);

        return view('penjualan.show', compact('sale'));
    }

    public function bayar(StorePaymentRequest $request, Sale $sale)
    {
        $receivable = $sale->receivable;

        if (! $receivable || $receivable->sisa <= 0) {
            return back()->with('error', 'Penjualan ini sudah lunas.');
        }

        try {
            $this->financeService->payReceivable($receivable->id, $request->validated());

            return back()->with('success', 'Pembayaran berhasil dicatat');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function destroy(Sale $sale)
    {
        try {
            $this->salesService->deleteSale($sale);

            return redirect()->route('penjualan.index')
                ->with('success', 'Data penjualan berhasil dihapus');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function cetakNota(Sale $sale)
    {
        $sale->load(['customer', 'items.product']);

        return view('penjualan.nota', compact('sale'));
    }

    private function saleStock(int $productId): int
    {
        return $this->stockProductService->getCurrentStock($productId);
    }

    /**
     * @return array<string, mixed>
     */
    private function validateSale(Request $request): array
    {
        return $request->validate([
            'pembeli' => 'required_without:customer_id|nullable|string|max:150',
            'customer_id' => 'nullable|exists:customers,id',
            'tanggal' => 'required|date',
            'jenis' => 'required|in:kotak,halus',
            'jumlah' => 'required|integer|min:1',
            'harga_jual' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0',
            'dibayar' => 'nullable|numeric|min:0',
            'metode_bayar' => 'nullable|in:tunai,transfer',
            'jatuh_tempo' => 'nullable|date',
            'catatan' => 'nullable|string',
        ]);
    }

    /**
     * Tentukan metode, jumlah bayar, dan rekening dari input pengguna.
     *
     * @param  array<string, mixed>  $validated
     * @return array{metode: string, dibayar: float, rekening: string}
     */
    private function resolvePayment(array $validated, float $total): array
    {
        $dibayar = round((float) ($validated['dibayar'] ?? 0), 2);
        $pilihan = $validated['metode_bayar'] ?? 'tunai';
        $rekening = $pilihan === 'transfer' ? 'bank' : 'kas';

        if ($dibayar > $total + 0.001) {
            throw ValidationException::withMessages([
                'dibayar' => 'Jumlah dibayar tidak boleh melebihi total tagihan (Rp '.number_format($total, 0, ',', '.').').',
            ]);
        }

        $metode = match (true) {
            $total <= 0 => $pilihan,
            $dibayar >= $total => $pilihan,
            $dibayar <= 0 => 'utang',
            default => 'campuran',
        };

        return [
            'metode' => $metode,
            'dibayar' => $metode === 'campuran' ? $dibayar : 0.0,
            'rekening' => $rekening,
        ];
    }

    private function resolveCustomer(string $nama): Customer
    {
        $nama = trim($nama);

        return Customer::where('nama', $nama)->first()
            ?? Customer::create([
                'kode' => $this->codeGenerator->generateCustomerCode(),
                'nama' => $nama,
                'status' => 'aktif',
            ]);
    }
}
