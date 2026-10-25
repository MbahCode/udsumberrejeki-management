<?php

namespace App\Http\Controllers;

use App\Models\CashTransaction;
use App\Models\Payable;
use App\Models\Production;
use App\Models\Receivable;
use App\Models\Sale;
use App\Services\FinanceService;
use App\Services\ProductCatalogService;
use App\Services\StockKrosokService;
use App\Services\StockProductService;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function __construct(
        protected StockKrosokService $stockKrosokService,
        protected StockProductService $stockProductService,
        protected ProductCatalogService $catalog,
        protected FinanceService $financeService
    ) {}

    public function index()
    {
        $stokKrosok = $this->stockKrosokService->getCurrentStock();

        $kotak = $this->catalog->kotak();
        $halus = $this->catalog->halus();

        $stokKotak = $this->stockProductService->getCurrentStock($kotak->id);
        $stokHalus = $this->stockProductService->getCurrentStock($halus->id);

        $saldoKas = $this->financeService->getCashBalance('kas');
        $saldoBank = $this->financeService->getCashBalance('bank');

        $totalPiutang = Receivable::whereIn('status', ['belum_lunas', 'sebagian'])->sum('sisa');
        $totalHutang = Payable::whereIn('status', ['belum_lunas', 'sebagian'])->sum('sisa');

        $penjualanHariIni = Sale::whereDate('tanggal', today())->sum('total');

        $piutangJatuhTempo = Receivable::whereIn('status', ['belum_lunas', 'sebagian'])
            ->where(function ($query) {
                $query->whereNull('jatuh_tempo')
                    ->orWhereDate('jatuh_tempo', '<=', now()->addDays(7));
            })
            ->with(['customer', 'sale'])
            ->orderBy('jatuh_tempo')
            ->limit(6)
            ->get();

        $recentSales = Sale::with('customer')
            ->latest('tanggal')
            ->latest('id')
            ->limit(6)
            ->get();

        $hari = collect(range(6, 0))->map(fn (int $i): Carbon => now()->subDays($i)->startOfDay());
        $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

        $salesByDate = Sale::whereDate('tanggal', '>=', now()->subDays(6)->toDateString())
            ->groupBy('tanggal')
            ->selectRaw('DATE(tanggal) as date, SUM(total) as total')
            ->pluck('total', 'date');

        $salesChart = $hari->map(fn ($d) => [
            'label' => $namaHari[$d->dayOfWeek],
            'tanggal' => $d->format('d/m'),
            'total' => (float) ($salesByDate[$d->toDateString()] ?? 0),
        ]);

        $uangMasukBulanIni = (float) CashTransaction::where('tipe', 'masuk')
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->sum('jumlah');

        $uangKeluarBulanIni = (float) CashTransaction::where('tipe', 'keluar')
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->sum('jumlah');

        $cashByDate = CashTransaction::whereDate('tanggal', '>=', now()->subDays(6)->toDateString())
            ->groupBy('tanggal')
            ->selectRaw('DATE(tanggal) as date')
            ->selectRaw("SUM(CASE WHEN tipe = 'masuk' THEN jumlah ELSE 0 END) as masuk")
            ->selectRaw("SUM(CASE WHEN tipe = 'keluar' THEN jumlah ELSE 0 END) as keluar")
            ->get()
            ->keyBy('date');

        $cashChart = $hari->map(fn ($d) => [
            'label' => $namaHari[$d->dayOfWeek],
            'tanggal' => $d->format('d/m'),
            'masuk' => (float) ($cashByDate->get($d->toDateString())?->masuk ?? 0),
            'keluar' => (float) ($cashByDate->get($d->toDateString())?->keluar ?? 0),
        ]);

        $recentProductions = Production::query()
            ->latest('tanggal_produksi')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'stokKrosok',
            'stokKotak',
            'stokHalus',
            'kotak',
            'halus',
            'saldoKas',
            'saldoBank',
            'totalPiutang',
            'totalHutang',
            'penjualanHariIni',
            'piutangJatuhTempo',
            'recentSales',
            'salesChart',
            'uangMasukBulanIni',
            'uangKeluarBulanIni',
            'cashChart',
            'recentProductions'
        ));
    }
}
