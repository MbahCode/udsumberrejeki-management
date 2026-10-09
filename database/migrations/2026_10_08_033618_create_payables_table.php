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
        Schema::create('payables', function (Blueprint $table) {
            $table->id();
            $table->string('ref_type'); // krosok_harvest, krosok_purchase
            $table->unsignedBigInteger('ref_id');
            $table->string('pihak_type'); // petani, supplier
            $table->unsignedBigInteger('pihak_id');
            $table->date('tanggal');
            $table->decimal('total', 15, 2)->default(0);
            $table->decimal('terbayar', 15, 2)->default(0);
            $table->decimal('sisa', 15, 2)->default(0);
            $table->enum('status', ['belum_lunas', 'sebagian', 'lunas'])->default('belum_lunas');
            $table->date('jatuh_tempo')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payables');
    }
};
