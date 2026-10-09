<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cash_transactions', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->enum('tipe', ['masuk', 'keluar']);
            $table->enum('kategori', [
                'pelunasan_piutang',
                'pelunasan_hutang',
                'pembelian_krosok',
                'penjualan_tunai',
                'penjualan_transfer',
                'operasional',
                'lain_lain'
            ]);
            $table->string('sumber_ref')->nullable(); // sale, payment, krosok_purchase, other
            $table->unsignedBigInteger('sumber_id')->nullable();
            $table->decimal('jumlah', 15, 2)->default(0);
            $table->enum('rekening', ['kas', 'bank'])->default('kas');
            $table->text('keterangan')->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_transactions');
    }
};
