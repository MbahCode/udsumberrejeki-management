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
        Schema::create('productions', function (Blueprint $table) {
            $table->id();
            $table->string('kode_batch')->unique();
            $table->date('tanggal_produksi');
            $table->decimal('total_kg_pakai', 12, 2)->default(0);
            $table->integer('hasil_kotak_pcs')->default(0);
            $table->integer('hasil_halus_ball')->default(0);
            $table->decimal('susut_kg', 12, 2)->default(0);
            $table->text('keterangan')->nullable();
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
        Schema::dropIfExists('productions');
    }
};
