<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Production;
use App\Models\Sale;
use App\Models\User;
use App\Services\CodeGeneratorService;
use App\Services\ProductCatalogService;
use App\Services\StockProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CodeGeneratorTest extends TestCase
{
    use RefreshDatabase;

    private function makeCustomer(): Customer
    {
        return Customer::create([
            'kode' => 'CUST-TEST',
            'nama' => 'Pembeli Test',
        ]);
    }

    public function test_invoice_code_skips_soft_deleted_sale(): void
    {
        $user = User::factory()->create();
        $customer = $this->makeCustomer();
        $date = now()->format('Ymd');

        Sale::create([
            'kode_invoice' => "INV-{$date}-001",
            'tanggal' => now(),
            'customer_id' => $customer->id,
            'user_id' => $user->id,
        ]);

        $second = Sale::create([
            'kode_invoice' => "INV-{$date}-002",
            'tanggal' => now(),
            'customer_id' => $customer->id,
            'user_id' => $user->id,
        ]);
        $second->delete();

        $this->assertSame(
            "INV-{$date}-003",
            app(CodeGeneratorService::class)->generateInvoiceCode()
        );
    }

    public function test_invoice_code_regenerated_after_only_code_soft_deleted(): void
    {
        $user = User::factory()->create();
        $customer = $this->makeCustomer();
        $date = now()->format('Ymd');

        Sale::create([
            'kode_invoice' => "INV-{$date}-001",
            'tanggal' => now(),
            'customer_id' => $customer->id,
            'user_id' => $user->id,
        ])->delete();

        $this->assertSame(
            "INV-{$date}-002",
            app(CodeGeneratorService::class)->generateInvoiceCode()
        );
    }

    public function test_batch_code_skips_soft_deleted_production(): void
    {
        $user = User::factory()->create();
        $date = now()->format('Ymd');

        Production::create([
            'kode_batch' => "BATCH-{$date}-001",
            'tanggal_produksi' => now(),
            'user_id' => $user->id,
        ])->delete();

        $this->assertSame(
            "BATCH-{$date}-002",
            app(CodeGeneratorService::class)->generateBatchCode()
        );
    }

    public function test_creating_sale_after_delete_does_not_collide(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $productId = app(ProductCatalogService::class)->kotak()->id;
        app(StockProductService::class)->addStock(
            $productId,
            'adjustment',
            0,
            100,
            'Stok awal',
            now()->format('Y-m-d')
        );

        $payload = [
            'pembeli' => 'Pembeli Collision',
            'tanggal' => now()->format('Y-m-d'),
            'jenis' => 'kotak',
            'jumlah' => 1,
            'harga_jual' => 1000,
            'diskon' => 0,
            'dibayar' => 0,
        ];

        $this->post(route('penjualan.store'), $payload)->assertRedirect();
        $this->post(route('penjualan.store'), $payload)->assertRedirect();

        Sale::orderByDesc('id')->first()->delete();

        $this->post(route('penjualan.store'), $payload)->assertRedirect();

        $codes = Sale::withTrashed()->pluck('kode_invoice');
        $this->assertSame($codes->count(), $codes->unique()->count());
        $this->assertSame(3, Sale::withTrashed()->count());
    }
}
