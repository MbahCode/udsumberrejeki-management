<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\KrosokHarvest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UiFeedbackTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    public function test_detail_show_page_can_be_loaded_as_modal_fragment(): void
    {
        $customer = Customer::create([
            'kode' => 'CUST-001',
            'nama' => 'Customer Popup',
            'tipe' => 'umum',
            'limit_utang' => 0,
            'status' => 'aktif',
        ]);

        $page = $this->get(route('master.customer.show', $customer));
        $page->assertOk()
            ->assertSee('id="sidebar"', false)
            ->assertSee('id="detail-modal"', false);

        $fragment = $this->get(route('master.customer.show', $customer).'?embed=1');
        $fragment->assertOk()
            ->assertSee('id="detail-embed"', false)
            ->assertSee('data-title="Detail Customer"', false)
            ->assertSee('data-subtitle="Customer Popup"', false)
            ->assertSee('data-detail-dismiss', false)
            ->assertSee('data-edit-open', false)
            ->assertDontSee('id="sidebar"', false)
            ->assertDontSee('id="detail-modal"', false);

        $this->get(route('master.customer.index'))
            ->assertOk()
            ->assertSee('href="'.route('master.customer.show', $customer).'"', false)
            ->assertSee('data-detail-open', false)
            ->assertSee('href="'.route('master.customer.edit', $customer).'"', false)
            ->assertSee('data-edit-open', false)
            ->assertSee('id="edit-modal"', false)
            ->assertSee('id="pdf-preview"', false);
    }

    public function test_edit_forms_can_be_loaded_as_neat_modal_fragments(): void
    {
        $customer = Customer::create([
            'kode' => 'CUST-003',
            'nama' => 'Customer Edit',
            'tipe' => 'umum',
            'limit_utang' => 0,
            'status' => 'aktif',
        ]);

        $this->get(route('master.customer.edit', $customer).'?embed=1')
            ->assertOk()
            ->assertSee('id="detail-embed"', false)
            ->assertSee('data-title="Edit Customer"', false)
            ->assertSee('id="edit_nama"', false)
            ->assertSee('data-edit-cancel', false)
            ->assertDontSee('id="sidebar"', false)
            ->assertDontSee('id="edit-modal"', false);

        $this->post(route('krosok.panen.store'), [
            'petani_nama' => 'Petani Edit',
            'tanggal' => now()->format('Y-m-d'),
            'qty_kg' => 10,
            'harga_per_kg' => 1000,
            'dibayar' => 0,
        ])->assertSessionHasNoErrors();

        $harvest = KrosokHarvest::firstOrFail();

        $this->get(route('krosok.panen.edit', $harvest).'?embed=1')
            ->assertOk()
            ->assertSee('data-title="Edit Panen"', false)
            ->assertSee('id="edit_qty_kg"', false)
            ->assertSee('id="edit_totalPreview"', false)
            ->assertDontSee('id="qty_kg"', false);
    }

    public function test_upload_proof_components_show_selection_and_saved_indicators(): void
    {
        $this->get(route('krosok.panen.index'))
            ->assertOk()
            ->assertSee('data-proof-input', false)
            ->assertSee('data-proof-feedback', false)
            ->assertSee('data-proof-field', false);

        $this->post(route('krosok.panen.store'), [
            'petani_nama' => 'Petani Indikator',
            'tanggal' => now()->format('Y-m-d'),
            'qty_kg' => 50,
            'harga_per_kg' => 1000,
            'dibayar' => 25000,
            'foto_bukti' => UploadedFile::fake()->image('panen-bukti.jpg'),
        ])->assertSessionHasNoErrors();

        $harvest = KrosokHarvest::firstOrFail();

        $this->get(route('krosok.panen.edit', $harvest))
            ->assertOk()
            ->assertSee('data-proof-existing="1"', false)
            ->assertSee('Bukti tersimpan')
            ->assertSee('panen-bukti.jpg');
    }

    public function test_flash_and_validation_messages_render_as_toasts_without_duplicate_banner(): void
    {
        $this->followingRedirects()
            ->post(route('master.customer.store'), [
                'kode' => 'CUST-002',
                'nama' => 'Customer Toast',
                'tipe' => 'umum',
                'limit_utang' => 0,
                'status' => 'aktif',
            ])
            ->assertOk()
            ->assertSee('data-toast-item', false)
            ->assertSee('Data customer berhasil ditambahkan')
            ->assertDontSee('class="mb-4 flex items-start gap-2 rounded-xl border border-green-200', false);

        $this->followingRedirects()
            ->post(route('master.customer.store'), [
                'kode' => '',
                'nama' => '',
                'tipe' => 'umum',
                'limit_utang' => 0,
                'status' => 'aktif',
            ])
            ->assertOk()
            ->assertSee('data-toast-item', false)
            ->assertSee('Periksa kembali input:', false)
            ->assertSee('role="alert"', false);
    }

    public function test_pdf_reports_stream_inline_and_download_only_when_requested(): void
    {
        $endpoints = [
            route('laporan.keuangan.pdf'),
            route('laporan.utang-piutang.pdf'),
            route('laporan.rekapan.pdf'),
        ];

        foreach ($endpoints as $url) {
            $inline = $this->get($url);
            $inline->assertOk()
                ->assertHeader('Content-Type', 'application/pdf');

            $this->assertStringStartsWith('inline;', (string) $inline->headers->get('Content-Disposition'));

            $download = $this->get($url.'?download=1');
            $download->assertOk()
                ->assertHeader('Content-Type', 'application/pdf');

            $this->assertStringStartsWith('attachment;', (string) $download->headers->get('Content-Disposition'));
        }
    }
}
