<?php

namespace Tests\Feature;

use App\Models\Attachment;
use App\Models\Payment;
use App\Models\Receivable;
use App\Models\Sale;
use App\Models\User;
use App\Services\ProductCatalogService;
use App\Services\StockProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AttachmentTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private int $productId;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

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

    private function createUnpaidSale(): Sale
    {
        $this->post(route('penjualan.store'), [
            'pembeli' => 'Pembeli Bukti',
            'tanggal' => now()->format('Y-m-d'),
            'jenis' => 'kotak',
            'jumlah' => 2,
            'harga_jual' => 1000,
            'diskon' => 0,
            'dibayar' => 0,
        ])->assertRedirect();

        return Sale::firstOrFail();
    }

    /**
     * @return array<string, UploadedFile>
     */
    private function buktiFiles(): array
    {
        return [
            'bukti_nota' => UploadedFile::fake()->image('nota.jpg'),
            'bukti_bayar' => UploadedFile::fake()->image('bayar.jpg'),
            'screenshot_transfer' => UploadedFile::fake()->image('transfer.jpg'),
        ];
    }

    public function test_uploading_complete_proof_set_on_sale_stores_three_attachments(): void
    {
        $sale = $this->createUnpaidSale();

        $this->post(route('penjualan.bukti.store', $sale), $this->buktiFiles())
            ->assertSessionHasNoErrors();

        $this->assertSame(3, $sale->attachments()->count());

        foreach ($sale->attachments as $attachment) {
            Storage::disk('public')->assertExists($attachment->path);
            $this->assertSame($this->user->id, $attachment->user_id);
        }
    }

    public function test_partial_proof_upload_is_rejected(): void
    {
        $sale = $this->createUnpaidSale();

        $this->post(route('penjualan.bukti.store', $sale), [
            'bukti_nota' => UploadedFile::fake()->image('nota.jpg'),
        ])->assertSessionHasErrors('bukti_bayar');

        $this->assertSame(0, $sale->attachments()->count());
    }

    public function test_non_image_proof_is_rejected(): void
    {
        $sale = $this->createUnpaidSale();

        $files = $this->buktiFiles();
        $files['bukti_nota'] = UploadedFile::fake()->create('nota.pdf', 100, 'application/pdf');

        $this->post(route('penjualan.bukti.store', $sale), $files)
            ->assertSessionHasErrors('bukti_nota');

        $this->assertSame(0, $sale->attachments()->count());
    }

    public function test_replacing_one_proof_keeps_the_other_two(): void
    {
        $sale = $this->createUnpaidSale();
        $this->post(route('penjualan.bukti.store', $sale), $this->buktiFiles())->assertSessionHasNoErrors();

        $oldPath = $sale->fresh()->attachment('bukti_nota')->path;

        $this->post(route('penjualan.bukti.store', $sale), [
            'bukti_nota' => UploadedFile::fake()->image('nota-baru.jpg'),
        ])->assertSessionHasNoErrors();

        $sale = $sale->fresh();
        $this->assertSame(3, $sale->attachments()->count());
        $this->assertNotSame($oldPath, $sale->attachment('bukti_nota')->path);
        Storage::disk('public')->assertMissing($oldPath);
    }

    public function test_deleting_a_proof_removes_row_and_file(): void
    {
        $sale = $this->createUnpaidSale();
        $this->post(route('penjualan.bukti.store', $sale), $this->buktiFiles())->assertSessionHasNoErrors();

        $sale = $sale->fresh();
        $path = $sale->attachment('bukti_bayar')->path;

        $this->delete(route('attachments.destroy', ['sale', $sale->id, 'bukti_bayar']))
            ->assertSessionHasNoErrors();

        $sale = $sale->fresh();
        $this->assertSame(2, $sale->attachments()->count());
        $this->assertNull($sale->attachment('bukti_bayar'));
        Storage::disk('public')->assertMissing($path);
    }

    public function test_payment_can_store_proof_files(): void
    {
        $sale = $this->createUnpaidSale();
        $receivable = Receivable::where('sale_id', $sale->id)->firstOrFail();

        $this->post(route('penjualan.bayar', $sale), array_merge([
            'tanggal_bayar' => now()->format('Y-m-d'),
            'jumlah_bayar' => 1000,
            'metode' => 'transfer',
        ], $this->buktiFiles()))->assertSessionHasNoErrors();

        $payment = Payment::latest('id')->firstOrFail();

        $this->assertSame(3, $payment->attachments()->count());
        $this->assertNull($payment->bukti_nota_path);
        $this->assertTrue($payment->bukti_lengkap);
        $this->assertEquals(1000, $receivable->fresh()->terbayar);
    }

    public function test_payment_with_incomplete_proof_is_rejected(): void
    {
        $sale = $this->createUnpaidSale();

        $this->post(route('penjualan.bayar', $sale), [
            'tanggal_bayar' => now()->format('Y-m-d'),
            'jumlah_bayar' => 1000,
            'metode' => 'tunai',
            'bukti_nota' => UploadedFile::fake()->image('nota.jpg'),
        ])->assertSessionHasErrors('bukti_nota');

        $this->assertSame(0, Payment::count());
        $this->assertSame(0, Attachment::count());
    }

    public function test_guest_cannot_upload_proof(): void
    {
        $sale = $this->createUnpaidSale();

        auth()->logout();

        $this->post(route('penjualan.bukti.store', $sale), $this->buktiFiles())
            ->assertRedirect(route('login'));

        $this->assertSame(0, $sale->attachments()->count());
    }

    public function test_pages_rendering_proof_panels_are_ok(): void
    {
        $sale = $this->createUnpaidSale();
        $this->post(route('penjualan.bukti.store', $sale), $this->buktiFiles())->assertSessionHasNoErrors();

        $this->get(route('penjualan.show', $sale))
            ->assertOk()
            ->assertSee('Bukti Transaksi Penjualan')
            ->assertSee('Lihat');

        $this->get(route('utang-piutang.index'))->assertOk();
        $this->get(route('dashboard'))->assertOk();
    }
}
