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

class PenjualanReversalTest extends TestCase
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

    public function test_utang_sale_reduces_stock_and_creates_receivable_then_reversal_restores(): void
    {
        $this->post(route('penjualan.store'), [
            'pembeli' => 'Pembeli Test',
            'tanggal' => now()->format('Y-m-d'),
            'jenis' => 'kotak',
            'jumlah' => 10,
            'harga_jual' => 1000,
            'diskon' => 0,
            'dibayar' => 0,
        ])->assertRedirect();

        $sale = Sale::first();
        $this->assertNotNull($sale);
        $this->assertSame('belum_lunas', $sale->status_bayar);
        $this->assertEquals(10000, $sale->total);
        $this->assertEquals(90, $this->currentStock());

        $receivable = Receivable::where('sale_id', $sale->id)->first();
        $this->assertNotNull($receivable);
        $this->assertEquals(10000, $receivable->sisa);

        $this->delete(route('penjualan.destroy', $sale))->assertRedirect(route('penjualan.index'));

        $this->assertSoftDeleted('sales', ['id' => $sale->id]);
        $this->assertSame(100, $this->currentStock());
        $this->assertSame(0, Receivable::where('sale_id', $sale->id)->count());
    }

    public function test_tunai_sale_creates_cash_and_reversal_removes_it(): void
    {
        $this->post(route('penjualan.store'), [
            'pembeli' => 'Pembeli Tunai',
            'tanggal' => now()->format('Y-m-d'),
            'jenis' => 'kotak',
            'jumlah' => 5,
            'harga_jual' => 2000,
            'diskon' => 0,
            'dibayar' => 10000,
        ])->assertRedirect();

        $sale = Sale::first();
        $this->assertSame('tunai', $sale->metode_bayar);
        $this->assertSame('lunas', $sale->status_bayar);
        $this->assertSame(0, Receivable::where('sale_id', $sale->id)->count());
        $this->assertSame(1, CashTransaction::where('sumber_ref', 'sale')->count());
        $this->assertSame(95, $this->currentStock());

        $this->delete(route('penjualan.destroy', $sale))->assertRedirect(route('penjualan.index'));

        $this->assertSame(0, CashTransaction::where('sumber_ref', 'sale')->count());
        $this->assertSame(100, $this->currentStock());
    }

    public function test_diskon_reduces_total(): void
    {
        $this->post(route('penjualan.store'), [
            'pembeli' => 'Pembeli Diskon',
            'tanggal' => now()->format('Y-m-d'),
            'jenis' => 'kotak',
            'jumlah' => 10,
            'harga_jual' => 1000,
            'diskon' => 2500,
            'dibayar' => 0,
        ])->assertRedirect();

        $sale = Sale::first();
        $this->assertEquals(10000, $sale->subtotal);
        $this->assertEquals(2500, $sale->diskon);
        $this->assertEquals(7500, $sale->total);
        $this->assertEquals(7500, Sale::first()->sisa_bayar);
    }

    public function test_sale_with_payment_cannot_be_deleted(): void
    {
        $this->post(route('penjualan.store'), [
            'pembeli' => 'Pembeli Bayar',
            'tanggal' => now()->format('Y-m-d'),
            'jenis' => 'kotak',
            'jumlah' => 10,
            'harga_jual' => 1000,
            'diskon' => 0,
            'dibayar' => 0,
        ]);

        $sale = Sale::first();
        $receivable = Receivable::where('sale_id', $sale->id)->first();

        $this->post(route('penjualan.bayar', $sale), [
            'tanggal_bayar' => now()->format('Y-m-d'),
            'jumlah_bayar' => 4000,
            'metode' => 'tunai',
        ])->assertRedirect();

        $this->assertSame(1, $receivable->fresh()->payments()->count());

        $this->delete(route('penjualan.destroy', $sale))->assertRedirect();

        $this->assertNotSoftDeleted('sales', ['id' => $sale->id]);
        $this->assertSame(90, $this->currentStock());
    }
}
