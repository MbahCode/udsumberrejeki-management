<?php

namespace App\Http\Controllers;

use App\Enums\KategoriKas;
use App\Models\CashTransaction;
use App\Models\KrosokStockMovement;
use App\Models\Payable;
use App\Models\Production;
use App\Models\Receivable;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Services\FinanceService;
use App\Services\ProductCatalogService;
use App\Services\StockKrosokService;
use App\Services\StockProductService;
use Carbon\Exceptions\InvalidFormatException;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    private const KATEGORI_KAS_PENJUALAN = [
        'penjualan_tunai',
        'penjualan_transfer',
        'pelunasan_piutang',
    ];

    public function __construct(
        protected StockKrosokService $stockKrosokService,
        protected StockProductService $stockProductService,
        protected ProductCatalogService $catalog,
        protected FinanceService $financeService
    ) {}

    public function index(Request $request): View
    {
        [$dari, $sampai] = $this->resolveRentang($request);

        $stokKrosok = $this->stockKrosokService->getCurrentStock();

        $mutasiQuery = KrosokStockMovement::query();
        $this->filterRentang($mutasiQuery, $dari, $sampai, 'tanggal');
        $mutasiMasuk = (float) (clone $mutasiQuery)->sum('qty_kg_masuk');
        $mutasiKeluar = (float) (clone $mutasiQuery)->sum('qty_kg_keluar');
        $mutasiNeto = $mutasiMasuk - $mutasiKeluar;

        $kotak = $this->catalog->kotak();
        $halus = $this->catalog->halus();

        $stokKotak = $this->stockProductService->getCurrentStock($kotak->id);
        $stokHalus = $this->stockProductService->getCurrentStock($halus->id);

        $saldoKas = $this->financeService->getCashBalance('kas');
        $saldoBank = $this->financeService->getCashBalance('bank');

        $totalPiutang = Receivable::whereIn('status', ['belum_lunas', 'sebagian'])->sum('sisa');
        $totalHutang = Payable::whereIn('status', ['belum_lunas', 'sebagian'])->sum('sisa');

        $salesQuery = $this->salesQuery($dari, $sampai);

        $penjualanRentang = (float) (clone $salesQuery)->sum('sales.total');
        $transaksiRentang = (clone $salesQuery)->count('sales.id');
        $pelangganAktif = (clone $salesQuery)
            ->whereNotNull('sales.customer_id')
            ->distinct()
            ->count('sales.customer_id');

        $transaksiRentangList = (clone $salesQuery)
            ->with('customer')
            ->latest('sales.tanggal')
            ->latest('sales.id')
            ->limit(6)
            ->get();

        $produkTerlarisQuery = SaleItem::query()
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->join('products', 'products.id', '=', 'sale_items.product_id')
            ->whereNull('sales.deleted_at')
            ->whereNull('products.deleted_at')
            ->where('sale_items.qty', '>', 0)
            ->selectRaw('products.id, products.nama, products.satuan, SUM(sale_items.qty) as qty, SUM(sale_items.subtotal) as omzet')
            ->groupBy('products.id', 'products.nama', 'products.satuan')
            ->orderByDesc('qty');
        $this->filterRentang($produkTerlarisQuery, $dari, $sampai, 'sales.tanggal');
        $produkTerlaris = $produkTerlarisQuery->limit(5)->get();

        $kasMasukNonPenjualan = CashTransaction::query()
            ->where('tipe', 'masuk')
            ->whereNotIn('kategori', self::KATEGORI_KAS_PENJUALAN);
        $this->filterRentang($kasMasukNonPenjualan, $dari, $sampai, 'tanggal');
        $kasMasukNonPenjualanRentang = (float) (clone $kasMasukNonPenjualan)->sum('jumlah');

        $kasKeluarQuery = CashTransaction::query()->where('tipe', 'keluar');
        $this->filterRentang($kasKeluarQuery, $dari, $sampai, 'tanggal');
        $kasKeluarRentang = (float) $kasKeluarQuery->sum('jumlah');

        $kasNonPenjualanPerKategori = (clone $kasMasukNonPenjualan)
            ->selectRaw('kategori, SUM(jumlah) as total')
            ->groupBy('kategori')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row): array => [
                'label' => $this->labelKategoriKas((string) $row->kategori),
                'total' => (float) $row->total,
            ]);

        $piutangJatuhTempo = Receivable::whereIn('status', ['belum_lunas', 'sebagian'])
            ->where(function ($query) {
                $query->whereNull('jatuh_tempo')
                    ->orWhereDate('jatuh_tempo', '<=', now()->addDays(7));
            })
            ->with(['customer', 'sale'])
            ->orderBy('jatuh_tempo')
            ->limit(6)
            ->get();

        [$salesChart, $cashChart] = $this->buildTrenChart($sampai);

        $recentProductions = Production::query()
            ->latest('tanggal_produksi')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact(
            'dari',
            'sampai',
            'stokKrosok',
            'mutasiMasuk',
            'mutasiKeluar',
            'mutasiNeto',
            'stokKotak',
            'stokHalus',
            'kotak',
            'halus',
            'saldoKas',
            'saldoBank',
            'totalPiutang',
            'totalHutang',
            'penjualanRentang',
            'transaksiRentang',
            'pelangganAktif',
            'transaksiRentangList',
            'produkTerlaris',
            'kasMasukNonPenjualanRentang',
            'kasKeluarRentang',
            'kasNonPenjualanPerKategori',
            'piutangJatuhTempo',
            'salesChart',
            'cashChart',
            'recentProductions'
        ));
    }

    /**
     * @return array{Carbon, Carbon}
     */
    private function resolveRentang(Request $request): array
    {
        $fallback = today();
        $dari = $this->parseTanggal($request->input('tanggal_dari'), $fallback)->startOfDay();
        $sampai = $this->parseTanggal($request->input('tanggal_sampai'), $dari)->endOfDay();

        if ($dari->greaterThan($sampai)) {
            return [
                $sampai->copy()->startOfDay(),
                $dari->copy()->endOfDay(),
            ];
        }

        return [$dari, $sampai];
    }

    private function parseTanggal(mixed $nilai, Carbon $fallback): Carbon
    {
        if (! is_string($nilai) || trim($nilai) === '') {
            return $fallback->copy();
        }

        $teks = trim($nilai);

        try {
            $tanggal = Carbon::createFromFormat('!Y-m-d', $teks);
        } catch (InvalidFormatException) {
            return $fallback->copy();
        }

        if ($tanggal === false || $tanggal->format('Y-m-d') !== $teks) {
            return $fallback->copy();
        }

        return $tanggal;
    }

    private function filterRentang(Builder $query, Carbon $dari, Carbon $sampai, string $kolom): Builder
    {
        return $query
            ->whereDate($kolom, '>=', $dari->toDateString())
            ->whereDate($kolom, '<=', $sampai->toDateString());
    }

    private function salesQuery(Carbon $dari, Carbon $sampai): Builder
    {
        $query = Sale::query()->whereNull('sales.deleted_at');

        return $this->filterRentang($query, $dari, $sampai, 'sales.tanggal');
    }

    /**
     * @return array{0: Collection<int, array{label: string, tanggal: string, total: float}>, 1: Collection<int, array{label: string, tanggal: string, masuk: float, keluar: float}>}
     */
    private function buildTrenChart(Carbon $sampai): array
    {
        $akhir = $sampai->copy()->startOfDay();
        $awal = $akhir->copy()->subDays(6);
        $hari = collect(range(6, 0))->map(fn (int $i): Carbon => $akhir->copy()->subDays($i));
        $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];

        $salesByDate = Sale::query()
            ->whereNull('sales.deleted_at')
            ->whereDate('sales.tanggal', '>=', $awal->toDateString())
            ->whereDate('sales.tanggal', '<=', $akhir->toDateString())
            ->groupBy('sales.tanggal')
            ->selectRaw('DATE(sales.tanggal) as date, SUM(sales.total) as total')
            ->pluck('total', 'date');

        $salesChart = $hari->map(fn (Carbon $d): array => [
            'label' => $namaHari[$d->dayOfWeek],
            'tanggal' => $d->format('d/m'),
            'total' => (float) ($salesByDate[$d->toDateString()] ?? 0),
        ]);

        $kasFiltered = CashTransaction::query()
            ->where(function ($query): void {
                $query->where('tipe', 'masuk')
                    ->whereNotIn('kategori', self::KATEGORI_KAS_PENJUALAN)
                    ->orWhere('tipe', 'keluar');
            })
            ->whereDate('tanggal', '>=', $awal->toDateString())
            ->whereDate('tanggal', '<=', $akhir->toDateString())
            ->groupBy('tanggal')
            ->selectRaw('DATE(tanggal) as date')
            ->selectRaw("SUM(CASE WHEN tipe = 'masuk' THEN jumlah ELSE 0 END) as masuk")
            ->selectRaw("SUM(CASE WHEN tipe = 'keluar' THEN jumlah ELSE 0 END) as keluar")
            ->get()
            ->keyBy('date');

        $cashChart = $hari->map(fn (Carbon $d): array => [
            'label' => $namaHari[$d->dayOfWeek],
            'tanggal' => $d->format('d/m'),
            'masuk' => (float) ($kasFiltered->get($d->toDateString())?->masuk ?? 0),
            'keluar' => (float) ($kasFiltered->get($d->toDateString())?->keluar ?? 0),
        ]);

        return [$salesChart, $cashChart];
    }

    private function labelKategoriKas(string $kategori): string
    {
        return match ($kategori) {
            KategoriKas::PELUNASAN_HUTANG->value => 'Pelunasan Hutang',
            KategoriKas::PEMBELIAN_KROSOK->value => 'Pembelian Krosok',
            KategoriKas::OPERASIONAL->value => 'Operasional',
            KategoriKas::LAIN_LAIN->value => 'Lain-lain',
            default => ucwords(str_replace('_', ' ', $kategori)),
        };
    }
}
