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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('ref_type'); // sale, payable, receivable
            $table->unsignedBigInteger('ref_id');
            $table->string('pihak_type'); // customer, petani, supplier
            $table->unsignedBigInteger('pihak_id');
            $table->date('tanggal_bayar');
            $table->decimal('jumlah_bayar', 15, 2)->default(0);
            $table->enum('metode', ['tunai', 'transfer'])->default('tunai');
            $table->string('no_bukti')->nullable();
            $table->string('diterima_oleh')->nullable();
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
        Schema::dropIfExists('payments');
    }
};
