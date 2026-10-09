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
        Schema::create('krosok_purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('no_nota')->nullable();
            $table->decimal('qty_kg', 12, 2)->default(0);
            $table->integer('qty_zak')->default(0);
            $table->decimal('harga_per_kg', 15, 2)->default(0);
            $table->decimal('harga_per_zak', 15, 2)->default(0);
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->enum('metode_bayar', ['tunai', 'transfer', 'utang'])->default('tunai');
            $table->enum('status_bayar', ['belum_dibayar', 'sebagian', 'lunas'])->default('lunas');
            $table->decimal('terbayar', 15, 2)->default(0);
            $table->decimal('sisa_bayar', 15, 2)->default(0);
            $table->date('jatuh_tempo')->nullable();
            $table->text('catatan')->nullable();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('krosok_purchases');
    }
};
