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
        Schema::table('payments', function (Blueprint $table) {
            $table->string('bukti_nota_path')->nullable()->after('no_bukti');
            $table->string('bukti_bayar_path')->nullable()->after('bukti_nota_path');
            $table->string('screenshot_transfer_path')->nullable()->after('bukti_bayar_path');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['bukti_nota_path', 'bukti_bayar_path', 'screenshot_transfer_path']);
        });
    }
};
