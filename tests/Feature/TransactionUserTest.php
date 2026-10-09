<?php

namespace Tests\Feature;

use App\Models\KrosokHarvest;
use App\Models\KrosokStockMovement;
use App\Models\Payable;
use App\Models\Petani;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionUserTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_id_is_recorded_when_creating_harvest(): void
    {
        $user = User::factory()->create();

        $petani = Petani::create([
            'kode' => 'P0001',
            'nama' => 'Budi Santoso',
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($user)->post(route('krosok.panen.store'), [
            'petani_id' => $petani->id,
            'tanggal' => now()->format('Y-m-d'),
            'qty_kg' => 100,
            'qty_zak' => 2,
            'harga_per_kg' => 5000,
            'harga_per_zak' => 1000,
            'catatan' => null,
        ]);

        $response->assertRedirect(route('krosok.panen.index'));

        $harvest = KrosokHarvest::first();
        $this->assertNotNull($harvest);
        $this->assertSame($user->id, $harvest->user_id);

        $this->assertSame($user->id, KrosokStockMovement::first()->user_id);

        $this->assertSame(1, Payable::count());
    }

    public function test_guests_cannot_create_transactions(): void
    {
        $petani = Petani::create([
            'kode' => 'P0002',
            'nama' => 'Siti Aminah',
            'status' => 'aktif',
        ]);

        $this->post(route('krosok.panen.store'), [
            'petani_id' => $petani->id,
            'tanggal' => now()->format('Y-m-d'),
            'qty_kg' => 10,
            'qty_zak' => 1,
            'harga_per_kg' => 1000,
            'harga_per_zak' => 1000,
        ])->assertRedirect(route('login'));

        $this->assertSame(0, KrosokHarvest::count());
    }
}
