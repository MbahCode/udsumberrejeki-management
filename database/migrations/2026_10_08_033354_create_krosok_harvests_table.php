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
        Schema::create('krosok_harvests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('petani_id')->constrained('petanis')->cascadeOnDelete();
            $table->date('tanggal');
            $table->decimal('qty_kg', 12, 2)->default(0);
            $table->integer('qty_zak')->default(0);
            $table->decimal('harga_per_kg', 15, 2)->default(0);
            $table->decimal('harga_per_zak', 15, 2)->default(0);
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->enum('status_bayar', ['belum_dibayar', 'sebagian', 'lunas'])->default('belum_dibayar');
            $table->decimal('terbayar', 15, 2)->default(0);
            $table->decimal('sisa_bayar', 15, 2)->default(0);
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
        Schema::dropIfExists('krosok_harvests');
    }
};
