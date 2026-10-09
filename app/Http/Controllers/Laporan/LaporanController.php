<?php

namespace App\Http\Controllers\Laporan;

use App\Http\Controllers\Controller;
use App\Models\CashTransaction;
use App\Models\Customer;
use App\Models\Payable;
use App\Models\Petani;
use App\Models\Production;
use App\Models\Receivable;
use App\Models\Sale;
use App\Models\Supplier;
use App\Services\FinanceService;
use App\Services\StockKrosokService;
use App\Services\StockProductService;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class LaporanController extends Controller
{
    public function __construct(
        protected StockKrosokService $stockKrosokService,
        protected StockProductService $stockProductService,
        protected FinanceService $financeService
    ) {}

    public function keuangan(Request $request)
    {
        [$dari, $sampai, , $masuk, $keluar, $byKategori] = $this->buildKeuanganData($request);

        $query = CashTransaction::query()
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai);

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('tipe', 'like', "%{$search}%");
            });
        }

        $transactions = $query->orderBy('tanggal')->orderBy('id')->paginate(10)->withQueryString();

        return view('laporan.keuangan', compact(
            'dari',
            'sampai',
            'transactions',
            'masuk',
            'keluar',
            'byKategori'
        ) + ['selisih' => $masuk - $keluar]);
    }

    public function cetakKeuangan(Request $request)
    {
        [$dari, $sampai, $transactions, $masuk, $keluar, $byKategori] = $this->buildKeuanganData($request);

        return view('laporan.cetak-keuangan', compact(
            'dari',
            'sampai',
            'transactions',
            'masuk',
            'keluar',
            'byKategori'
        ) + ['selisih' => $masuk - $keluar]);
    }

    public function utangPiutang(Request $request)
    {
        [, , $totalPiutang, $totalHutang] = $this->buildUtangPiutangData($request);

        $search = trim((string) $request->get('search', ''));

        $receivableQuery = Receivable::with(['customer', 'sale'])
            ->whereIn('status', ['belum_lunas', 'sebagian']);

        $payableQuery = Payable::whereIn('status', ['belum_lunas', 'sebagian']);

        if ($request->filled('tanggal_dari')) {
            $receivableQuery->whereDate('tanggal', '>=', $request->tanggal_dari);
            $payableQuery->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $receivableQuery->whereDate('tanggal', '<=', $request->tanggal_sampai);
            $payableQuery->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        if ($search !== '') {
            $receivableQuery->where(function ($q) use ($search) {
                $q->whereHas('customer', fn ($c) => $c->where('nama', 'like', "%{$search}%"))
                    ->orWhereHas('sale', fn ($s) => $s->where('kode_invoice', 'like', "%{$search}%"));
            });

            $petaniIds = Petani::where('nama', 'like', "%{$search}%")->pluck('id');
            $supplierIds = Supplier::where('nama', 'like', "%{$search}%")->pluck('id');

            $payableQuery->where(function ($q) use ($petaniIds, $supplierIds) {
                $q->where(fn ($qq) => $qq->where('pihak_type', 'petani')->whereIn('pihak_id', $petaniIds))
                    ->orWhere(fn ($qq) => $qq->where('pihak_type', 'supplier')->whereIn('pihak_id', $supplierIds));
            });
        }

        $receivables = $receivableQuery
            ->orderBy('jatuh_tempo')->orderBy('id')
            ->paginate(10, ['*'], 'page_piutang')
            ->withQueryString();

        $payables = $payableQuery
            ->orderBy('jatuh_tempo')->orderBy('id')
            ->paginate(10, ['*'], 'page_hutang')
            ->withQueryString();

        return view('laporan.utang-piutang', compact(
            'receivables',
            'payables',
            'totalPiutang',
            'totalHutang'
        ));
    }

    public function cetakUtangPiutang(Request $request)
    {
        [$receivables, $payables, $totalPiutang, $totalHutang] = $this->buildUtangPiutangData($request);

        return view('laporan.cetak-utang-piutang', compact(
            'receivables',
            'payables',
            'totalPiutang',
            'totalHutang'
        ));
    }

    /**
     * @return array{0: string, 1: string, 2: Collection, 3: float, 4: float, 5: Collection}
     */
    private function buildKeuanganData(Request $request): array
    {
        $dari = $request->get('tanggal_dari', now()->startOfMonth()->toDateString());
        $sampai = $request->get('tanggal_sampai', now()->toDateString());

        $base = CashTransaction::query()
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai);

        $masuk = (float) (clone $base)->where('tipe', 'masuk')->sum('jumlah');
        $keluar = (float) (clone $base)->where('tipe', 'keluar')->sum('jumlah');

        $transactions = (clone $base)->orderBy('tanggal')->orderBy('id')->get();

        $byKategori = (clone $base)
            ->select('kategori')
            ->selectRaw('SUM(CASE WHEN tipe = ? THEN jumlah ELSE 0 END) as masuk', ['masuk'])
            ->selectRaw('SUM(CASE WHEN tipe = ? THEN jumlah ELSE 0 END) as keluar', ['keluar'])
            ->groupBy('kategori')
            ->get();

        return [$dari, $sampai, $transactions, $masuk, $keluar, $byKategori];
    }

    /**
     * @return array{0: Collection, 1: Collection, 2: float, 3: float}
     */
    private function buildUtangPiutangData(Request $request): array
    {
        $receivableQuery = Receivable::with(['customer', 'sale'])
            ->whereIn('status', ['belum_lunas', 'sebagian'])
            ->orderBy('jatuh_tempo')
            ->orderBy('id');

        $payableQuery = Payable::whereIn('status', ['belum_lunas', 'sebagian'])
            ->orderBy('jatuh_tempo')
            ->orderBy('id');

        if ($request->filled('tanggal_dari')) {
            $receivableQuery->whereDate('tanggal', '>=', $request->tanggal_dari);
            $payableQuery->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $receivableQuery->whereDate('tanggal', '<=', $request->tanggal_sampai);
            $payableQuery->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $receivables = $receivableQuery->get();
        $payables = $payableQuery->get()->each(function (Payable $payable) {
            $payable->pihak = $payable->pihak_type === 'petani'
                ? Petani::find($payable->pihak_id)
                : Supplier::find($payable->pihak_id);
        });

        return [$receivables, $payables, $receivables->sum('sisa'), $payables->sum('sisa')];
    }

    public function stokKrosok(Request $request)
    {
        $movements = $this->stockKrosokService->getStockMovements(
            $request->get('tanggal_dari'),
            $request->get('tanggal_sampai')
        );

        $currentStock = $this->stockKrosokService->getCurrentStock();

        return view('laporan.stok-krosok', compact('movements', 'currentStock'));
    }

    public function produksi(Request $request)
    {
        $query = Production::with(['user', 'krosokItems', 'outputs.product']);

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_produksi', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_produksi', '<=', $request->tanggal_sampai);
        }

        $productions = $query->orderBy('tanggal_produksi')->get();

        return view('laporan.produksi', compact('productions'));
    }

    public function stokJadi(Request $request)
    {
        $stockData = $this->stockProductService->getAllProductStocks();

        return view('laporan.stok-jadi', compact('stockData'));
    }

    public function penjualan(Request $request)
    {
        $query = Sale::with(['customer', 'items.product', 'user']);

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $sales = $query->orderBy('tanggal')->get();
        $totalPenjualan = $sales->sum('total');

        return view('laporan.penjualan', compact('sales', 'totalPenjualan'));
    }

    public function piutangAging(Request $request)
    {
        $customers = Customer::has('receivables')->with('receivables')->get();

        $data = $customers->map(function ($customer) {
            $aging = $this->financeService->getReceivableAging($customer->id);
            $totalPiutang = array_sum($aging);

            return [
                'customer' => $customer,
                'aging' => $aging,
                'total' => $totalPiutang,
            ];
        })->filter(fn ($item) => $item['total'] > 0);

        return view('laporan.piutang-aging', compact('data'));
    }

    public function hutang(Request $request)
    {
        $query = Payable::whereIn('status', ['belum_lunas', 'sebagian']);

        if ($request->filled('pihak_type')) {
            $query->where('pihak_type', $request->pihak_type);
        }

        $payables = $query->orderBy('tanggal')->get();
        $totalHutang = $payables->sum('sisa');

        return view('laporan.hutang', compact('payables', 'totalHutang'));
    }

    public function kas(Request $request)
    {
        $saldoKas = $this->financeService->getCashBalance('kas');
        $saldoBank = $this->financeService->getCashBalance('bank');
        $saldoTotal = $saldoKas + $saldoBank;

        return view('laporan.kas', compact('saldoKas', 'saldoBank', 'saldoTotal'));
    }
}
