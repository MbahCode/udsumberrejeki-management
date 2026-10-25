<?php

namespace Tests\Feature;

use App\Models\CashTransaction;
use App\Models\Receivable;
use App\Models\Sale;
use App\Models\User;
use App\Services\ProductCatalogService;
use App\Services\StockProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenjualanPaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private int $productId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->productId = app(ProductCatalogService::class)->kotak()->id;

        $this->actingAs($this->user);
        app(StockProductService::class)->addStock(
            $this->productId,
            'adjustment',
            0,
            100,
            'Stok awal',
            now()->format('Y-m-d')
        );
    }

    private function currentStock(): int
    {
        return app(StockProductService::class)->getCurrentStock($this->productId);
    }

    private function basePayload(array $overrides = []): array
    {
        return array_merge([
            'pembeli' => 'Pembeli Test',
            'tanggal' => now()->format('Y-m-d'),
            'jenis' => 'kotak',
            'jumlah' => 10,
            'harga_jual' => 1000,
            'diskon' => 0,
            'dibayar' => 0,
        ], $overrides);
    }

    public function test_full_transfer_payment_records_bank_cash_and_no_receivable(): void
    {
        $this->post(route('penjualan.store'), $this->basePayload([
            'dibayar' => 10000,
            'metode_bayar' => 'transfer',
        ]))->assertRedirect();

        $sale = Sale::first();
        $this->assertSame('transfer', $sale->metode_bayar);
        $this->assertSame('lunas', $sale->status_bayar);
        $this->assertEquals(0, $sale->sisa_bayar);
        $this->assertSame(0, Receivable::where('sale_id', $sale->id)->count());

        $cash = CashTransaction::where('sumber_ref', 'sale')->first();
        $this->assertNotNull($cash);
        $this->assertSame('bank', $cash->rekening);
        $this->assertSame('penjualan_transfer', $cash->kategori);
        $this->assertEquals(10000, $cash->jumlah);
    }

    public function test_partial_payment_creates_receivable_for_remainder_and_cash_for_dp(): void
    {
        $this->post(route('penjualan.store'), $this->basePayload([
            'dibayar' => 4000,
            'metode_bayar' => 'tunai',
        ]))->assertRedirect();

        $sale = Sale::first();
        $this->assertSame('campuran', $sale->metode_bayar);
        $this->assertSame('sebagian', $sale->status_bayar);
        $this->assertEquals(4000, $sale->dp_jumlah);
        $this->assertEquals(6000, $sale->sisa_bayar);

        $receivable = Receivable::where('sale_id', $sale->id)->first();
        $this->assertNotNull($receivable);
        $this->assertEquals(6000, $receivable->sisa);

        $cash = CashTransaction::where('sumber_ref', 'sale')->first();
        $this->assertNotNull($cash);
        $this->assertSame('kas', $cash->rekening);
        $this->assertEquals(4000, $cash->jumlah);
    }

    public function test_partial_transfer_payment_records_dp_in_bank(): void
    {
        $this->post(route('penjualan.store'), $this->basePayload([
            'dibayar' => 4000,
            'metode_bayar' => 'transfer',
        ]))->assertRedirect();

        $cash = CashTransaction::where('sumber_ref', 'sale')->first();
        $this->assertNotNull($cash);
        $this->assertSame('bank', $cash->rekening);
        $this->assertSame('penjualan_transfer', $cash->kategori);
        $this->assertEquals(4000, $cash->jumlah);
    }

    public function test_payment_exceeding_total_is_rejected(): void
    {
        $this->post(route('penjualan.store'), $this->basePayload([
            'dibayar' => 20000,
            'metode_bayar' => 'tunai',
        ]))->assertSessionHasErrors('dibayar');

        $this->assertSame(0, Sale::count());
        $this->assertSame(100, $this->currentStock());
    }

    public function test_zero_payment_creates_receivable_without_cash(): void
    {
        $this->post(route('penjualan.store'), $this->basePayload([
            'dibayar' => 0,
        ]))->assertRedirect();

        $sale = Sale::first();
        $this->assertSame('utang', $sale->metode_bayar);
        $this->assertSame('belum_lunas', $sale->status_bayar);
        $this->assertSame(0, CashTransaction::where('sumber_ref', 'sale')->count());

        $receivable = Receivable::where('sale_id', $sale->id)->first();
        $this->assertNotNull($receivable);
        $this->assertEquals(10000, $receivable->sisa);
    }

    public function test_editing_sale_recomputes_stock_finance_without_net_change(): void
    {
        $this->post(route('penjualan.store'), $this->basePayload([
            'dibayar' => 0,
        ]))->assertRedirect();

        $sale = Sale::first();
        $this->assertSame('utang', $sale->metode_bayar);
        $this->assertSame(90, $this->currentStock());

        $this->put(route('penjualan.update', $sale), $this->basePayload([
            'dibayar' => 10000,
            'metode_bayar' => 'tunai',
        ]))->assertRedirect(route('penjualan.show', $sale));

        $sale->refresh();
        $this->assertSame('tunai', $sale->metode_bayar);
        $this->assertSame('lunas', $sale->status_bayar);
        $this->assertEquals(0, $sale->sisa_bayar);
        $this->assertSame(90, $this->currentStock());
        $this->assertSame(0, Receivable::where('sale_id', $sale->id)->count());
        $this->assertSame(1, CashTransaction::where('sumber_ref', 'sale')->count());
    }
}
