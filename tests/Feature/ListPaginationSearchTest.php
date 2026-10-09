<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Receivable;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListPaginationSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_penjualan_list_paginates_ten_rows_per_page(): void
    {
        $user = User::factory()->create();
        $customer = $this->customer('Toko Sumber');

        for ($i = 1; $i <= 12; $i++) {
            $this->sale($user, $customer, $i);
        }

        $response = $this->actingAs($user)->get(route('penjualan.index'));

        $response->assertOk();

        $sales = $response->viewData('sales');
        $this->assertSame(10, $sales->perPage());
        $this->assertSame(12, $sales->total());
        $this->assertCount(10, $sales->items());
    }

    public function test_penjualan_search_filters_across_all_records(): void
    {
        $user = User::factory()->create();
        $customer = $this->customer('Toko Sumber');

        $this->sale($user, $customer, 1, ['catatan' => 'pesanan khusus garam halus']);
        $this->sale($user, $customer, 2);
        $this->sale($user, $customer, 3);

        $response = $this->actingAs($user)->get(route('penjualan.index', ['search' => 'khusus']));

        $response->assertOk();

        $sales = $response->viewData('sales');
        $this->assertSame(1, $sales->total());
        $this->assertSame('INV-0001', $sales->first()->kode_invoice);
    }

    public function test_penjualan_search_matches_customer_name(): void
    {
        $user = User::factory()->create();
        $matching = $this->customer('Koperasi Maju');
        $other = $this->customer('Warung Biasa');

        $this->sale($user, $matching, 1);
        $this->sale($user, $other, 2);

        $response = $this->actingAs($user)->get(route('penjualan.index', ['search' => 'Koperasi']));

        $sales = $response->viewData('sales');
        $this->assertSame(1, $sales->total());
        $this->assertSame($matching->id, $sales->first()->customer_id);
    }

    public function test_utang_piutang_search_filters_receivables_by_customer(): void
    {
        $user = User::factory()->create();
        $matching = $this->customer('Toko Sumber Rejeki');
        $other = $this->customer('Toko Lain');

        $this->receivable($user, $matching, 1);
        $this->receivable($user, $other, 2);

        $response = $this->actingAs($user)->get(route('utang-piutang.index', ['search' => 'Sumber Rejeki']));

        $response->assertOk();

        $receivables = $response->viewData('receivables');
        $this->assertSame(1, $receivables->total());
        $this->assertSame($matching->id, $receivables->first()->customer_id);
        $this->assertSame(0, $response->viewData('payables')->total());
    }

    public function test_utang_piutang_without_search_lists_all_open_receivables(): void
    {
        $user = User::factory()->create();
        $customer = $this->customer('Toko Sumber');

        $this->receivable($user, $customer, 1);
        $this->receivable($user, $customer, 2);

        $response = $this->actingAs($user)->get(route('utang-piutang.index'));

        $this->assertSame(2, $response->viewData('receivables')->total());
    }

    private function customer(string $nama): Customer
    {
        return Customer::create([
            'kode' => 'C'.str_pad((string) Customer::count() + 1, 4, '0', STR_PAD_LEFT),
            'nama' => $nama,
            'status' => 'aktif',
        ]);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function sale(User $user, Customer $customer, int $sequence, array $overrides = []): Sale
    {
        return Sale::create(array_merge([
            'kode_invoice' => 'INV-'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT),
            'tanggal' => now()->subDays($sequence)->format('Y-m-d'),
            'customer_id' => $customer->id,
            'total' => 1000 * $sequence,
            'user_id' => $user->id,
        ], $overrides));
    }

    private function receivable(User $user, Customer $customer, int $sequence): Receivable
    {
        $sale = $this->sale($user, $customer, $sequence);

        return Receivable::create([
            'sale_id' => $sale->id,
            'customer_id' => $customer->id,
            'tanggal' => $sale->tanggal,
            'total' => $sale->total,
            'terbayar' => 0,
            'sisa' => $sale->total,
            'status' => 'belum_lunas',
            'jatuh_tempo' => now()->addDays(3)->format('Y-m-d'),
        ]);
    }
}
