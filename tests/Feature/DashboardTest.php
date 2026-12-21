<?php

namespace Tests\Feature;

use App\Enums\KategoriKas;
use App\Models\CashTransaction;
use App\Models\Customer;
use App\Models\KrosokStockMovement;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use App\Services\ProductCatalogService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Customer $customerA;

    private Customer $customerB;

    private Product $kotak;

    private Product $halus;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->customerA = Customer::create(['kode' => 'CUST-A', 'nama' => 'Pelanggan A', 'tipe' => 'umum']);
        $this->customerB = Customer::create(['kode' => 'CUST-B', 'nama' => 'Pelanggan B', 'tipe' => 'agen']);

        $catalog = app(ProductCatalogService::class);
        $this->kotak = $catalog->kotak();
        $this->halus = $catalog->halus();

        $this->actingAs($this->user);
    }

    private function movement(string $tanggal, float $masuk, float $keluar, float $saldo): KrosokStockMovement
    {
        return KrosokStockMovement::create([
            'tanggal' => $tanggal,
            'tipe' => $masuk > 0 ? 'masuk' : 'keluar',
            'keterangan' => 'Data uji dashboard',
            'ref_type' => 'test',
            'ref_id' => 1,
            'qty_kg_masuk' => $masuk,
            'qty_kg_keluar' => $keluar,
            'saldo_kg' => $saldo,
            'user_id' => $this->user->id,
        ]);
    }

    private function sale(string $kode, Customer $customer, string $tanggal, float $total, string $statusBayar): Sale
    {
        return Sale::create([
            'kode_invoice' => $kode,
            'tanggal' => $tanggal,
            'customer_id' => $customer->id,
            'subtotal' => $total,
            'diskon' => 0,
            'total' => $total,
            'metode_bayar' => 'utang',
            'status_bayar' => $statusBayar,
            'user_id' => $this->user->id,
        ]);
    }

    private function cash(string $tipe, KategoriKas $kategori, float $jumlah, string $tanggal): CashTransaction
    {
        return CashTransaction::create([
            'tanggal' => $tanggal,
            'tipe' => $tipe,
            'kategori' => $kategori->value,
            'jumlah' => $jumlah,
            'rekening' => 'kas',
            'keterangan' => 'Data uji dashboard',
            'user_id' => $this->user->id,
        ]);
    }

    private function seedDashboardData(): void
    {
        $this->movement('2026-12-01', 200, 0, 200);
        $this->movement('2026-12-10', 20, 0, 220);
        $this->movement('2026-12-12', 0, 5, 215);

        $saleA = $this->sale('INV-DASH-001', $this->customerA, '2026-12-10', 100000, 'lunas');
        $saleB = $this->sale('INV-DASH-002', $this->customerA, '2026-12-12', 50000, 'sebagian');
        $this->sale('INV-DASH-003', $this->customerB, '2026-12-15', 25000, 'belum_lunas');
        $this->sale('INV-DASH-004', $this->customerB, '2026-12-16', 99999, 'lunas')->delete();
        $this->sale('INV-DASH-005', $this->customerB, '2026-12-09', 77777, 'lunas');

        SaleItem::create([
            'sale_id' => $saleA->id,
            'product_id' => $this->kotak->id,
            'qty' => 2,
            'harga_jual' => 50000,
            'diskon_item' => 0,
            'subtotal' => 100000,
        ]);
        SaleItem::create([
            'sale_id' => $saleB->id,
            'product_id' => $this->halus->id,
            'qty' => 1,
            'harga_jual' => 50000,
            'diskon_item' => 0,
            'subtotal' => 50000,
        ]);

        $this->cash('masuk', KategoriKas::PENJUALAN_TUNAI, 100000, '2026-12-10');
        $this->cash('masuk', KategoriKas::PENJUALAN_TRANSFER, 50000, '2026-12-12');
        $this->cash('masuk', KategoriKas::PELUNASAN_PIUTANG, 25000, '2026-12-15');
        $this->cash('masuk', KategoriKas::OPERASIONAL, 15000, '2026-12-14');
        $this->cash('masuk', KategoriKas::PEMBELIAN_KROSOK, 10000, '2026-12-16');
        $this->cash('keluar', KategoriKas::OPERASIONAL, 7000, '2026-12-17');
        $this->cash('masuk', KategoriKas::LAIN_LAIN, 5000, '2026-12-08');
    }

    public function test_ringkasan_menggunakan_data_nyata_dalam_rentang(): void
    {
        $this->seedDashboardData();

        $response = $this->get(route('dashboard', [
            'tanggal_dari' => '2026-12-10',
            'tanggal_sampai' => '2026-12-19',
        ]));

        $response->assertOk()
            ->assertSee('Rp 175.000')
            ->assertDontSee('Rp 99.999')
            ->assertDontSee('Rp 77.777')
            ->assertViewHas('penjualanRentang', fn ($nilai): bool => (float) $nilai === 175000.0)
            ->assertViewHas('transaksiRentang', 3)
            ->assertViewHas('pelangganAktif', 2)
            ->assertViewHas('stokKrosok', fn ($nilai): bool => (float) $nilai === 215.0)
            ->assertViewHas('mutasiMasuk', fn ($nilai): bool => (float) $nilai === 20.0)
            ->assertViewHas('mutasiKeluar', fn ($nilai): bool => (float) $nilai === 5.0)
            ->assertViewHas('mutasiNeto', fn ($nilai): bool => (float) $nilai === 15.0)
            ->assertViewHas('kasMasukNonPenjualanRentang', fn ($nilai): bool => (float) $nilai === 25000.0)
            ->assertViewHas('kasKeluarRentang', fn ($nilai): bool => (float) $nilai === 7000.0)
            ->assertViewHas('produkTerlaris', function ($produk): bool {
                $pertama = $produk->first();

                return $pertama?->nama === 'Garam Kotak' && (float) $pertama->qty === 2.0 && (float) $pertama->omzet === 100000.0;
            })
            ->assertViewHas('kasNonPenjualanPerKategori', function ($kategori): bool {
                $totals = $kategori->mapWithKeys(fn ($item): array => [$item['label'] => (float) $item['total']])->all();

                return $totals === [
                    'Operasional' => 15000.0,
                    'Pembelian Krosok' => 10000.0,
                ];
            })
            ->assertViewHas('salesChart', fn ($chart): bool => $chart->count() === 7 && $chart->last()['tanggal'] === '19/12')
            ->assertViewHas('cashChart', fn ($chart): bool => $chart->count() === 7 && $chart->last()['tanggal'] === '19/12');
    }

    public function test_tanggal_invalid_dan_terbalik_ditangani(): void
    {
        $sampai = today()->addDays(5)->toDateString();

        $this->get(route('dashboard', [
            'tanggal_dari' => 'bukan-tanggal',
            'tanggal_sampai' => $sampai,
        ]))
            ->assertOk()
            ->assertViewHas('dari', fn ($tanggal): bool => $tanggal->toDateString() === today()->toDateString())
            ->assertViewHas('sampai', fn ($tanggal): bool => $tanggal->toDateString() === today()->addDays(5)->toDateString());

        $this->get(route('dashboard', [
            'tanggal_dari' => '2026-12-19',
            'tanggal_sampai' => '2026-12-10',
        ]))
            ->assertOk()
            ->assertViewHas('dari', fn ($tanggal): bool => $tanggal->toDateString() === '2026-12-10')
            ->assertViewHas('sampai', fn ($tanggal): bool => $tanggal->toDateString() === '2026-12-19');
    }
}
