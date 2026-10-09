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
        Schema::create('krosok_stock_movements', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->enum('tipe', ['masuk', 'keluar']);
            $table->string('keterangan');
            $table->string('ref_type'); // harvest, purchase, production
            $table->unsignedBigInteger('ref_id');
            $table->decimal('qty_kg_masuk', 12, 2)->default(0);
            $table->decimal('qty_kg_keluar', 12, 2)->default(0);
            $table->decimal('saldo_kg', 12, 2)->default(0);
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('krosok_stock_movements');
    }
};
