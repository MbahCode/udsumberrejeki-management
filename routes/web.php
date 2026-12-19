<?php

use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Keuangan\HutangController;
use App\Http\Controllers\Keuangan\KasController;
use App\Http\Controllers\Keuangan\PiutangController;
use App\Http\Controllers\Keuangan\UtangPiutangController;
use App\Http\Controllers\Krosok\PanenController;
use App\Http\Controllers\Krosok\ProduksiController;
use App\Http\Controllers\Krosok\StokController;
use App\Http\Controllers\Laporan\LaporanController;
use App\Http\Controllers\Master\CustomerController;
use App\Http\Controllers\Master\PetaniController;
use App\Http\Controllers\Master\ProductController;
use App\Http\Controllers\Master\SupplierController;
use App\Http\Controllers\Penjualan\PenjualanController;
use App\Http\Controllers\ProdukJadi\StokProdukJadiController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:login');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    // 1. Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profil pengguna
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // 2. Panen Garam Krosok
    Route::resource('panen', PanenController::class)
        ->names('krosok.panen')
        ->except(['create']);

    // 3. Produksi Garam
    Route::resource('produksi', ProduksiController::class)
        ->names('krosok.produksi')
        ->except(['create']);

    // 4. Stok Garam
    Route::get('/stok', [StokController::class, 'index'])->name('krosok.stok.index');

    // 5. Penjualan
    Route::prefix('penjualan')->name('penjualan.')->group(function () {
        Route::resource('/', PenjualanController::class)
            ->parameters(['' => 'sale'])
            ->except(['create']);
        Route::post('{sale}/bayar', [PenjualanController::class, 'bayar'])->name('bayar');
        Route::get('{sale}/cetak-nota', [PenjualanController::class, 'cetakNota'])->name('cetak-nota');
    });

    // 6. Keuangan
    Route::get('/keuangan', [KasController::class, 'index'])->name('keuangan.kas.index');
    Route::post('/keuangan', [KasController::class, 'store'])->name('keuangan.kas.store');
    Route::get('/keuangan/{keuangan}/edit', [KasController::class, 'edit'])->name('keuangan.kas.edit');
    Route::put('/keuangan/{keuangan}', [KasController::class, 'update'])->name('keuangan.kas.update');
    Route::delete('/keuangan/{keuangan}', [KasController::class, 'destroy'])->name('keuangan.kas.destroy');

    // 7. Utang & Piutang
    Route::get('/utang-piutang', [UtangPiutangController::class, 'index'])->name('utang-piutang.index');
    Route::post('/utang-piutang/piutang/{receivable}/bayar', [UtangPiutangController::class, 'bayarPiutang'])->name('utang-piutang.piutang.bayar');
    Route::post('/utang-piutang/hutang/{payable}/bayar', [UtangPiutangController::class, 'bayarHutang'])->name('utang-piutang.hutang.bayar');
    Route::delete('/utang-piutang/pembayaran/{payment}', [UtangPiutangController::class, 'destroyPayment'])->name('utang-piutang.pembayaran.destroy');

    // 8. Laporan
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('keuangan', [LaporanController::class, 'keuangan'])->name('keuangan');
        Route::get('keuangan/cetak', [LaporanController::class, 'cetakKeuangan'])->name('keuangan.cetak');
        Route::get('keuangan/export', [LaporanController::class, 'exportKeuangan'])->name('keuangan.export');
        Route::get('keuangan/pdf', [LaporanController::class, 'pdfKeuangan'])->name('keuangan.pdf');
        Route::get('utang-piutang', [LaporanController::class, 'utangPiutang'])->name('utang-piutang');
        Route::get('utang-piutang/cetak', [LaporanController::class, 'cetakUtangPiutang'])->name('utang-piutang.cetak');
        Route::get('utang-piutang/export', [LaporanController::class, 'exportUtangPiutang'])->name('utang-piutang.export');
        Route::get('utang-piutang/pdf', [LaporanController::class, 'pdfUtangPiutang'])->name('utang-piutang.pdf');
        Route::get('rekapan', [LaporanController::class, 'rekapan'])->name('rekapan');
        Route::get('rekapan/export', [LaporanController::class, 'exportRekapan'])->name('rekapan.export');
        Route::get('rekapan/pdf', [LaporanController::class, 'pdfRekapan'])->name('rekapan.pdf');
    });

    // Bukti transaksi & pembayaran
    Route::post('penjualan/{sale}/bukti', [AttachmentController::class, 'storeSale'])->name('penjualan.bukti.store');
    Route::post('utang-piutang/pembayaran/{payment}/bukti', [AttachmentController::class, 'storePayment'])->name('utang-piutang.pembayaran.bukti.store');
    Route::delete('bukti/{type}/{id}/{jenis}', [AttachmentController::class, 'destroy'])->name('attachments.destroy');

    /*
    |--------------------------------------------------------------------------
    | Legacy routes (not shown in the main menu, kept so nothing breaks)
    |--------------------------------------------------------------------------
    */
    Route::prefix('master')->name('master.')->group(function () {
        Route::resource('petani', PetaniController::class)->except(['create']);
        Route::resource('supplier', SupplierController::class)->except(['create']);
        Route::resource('customer', CustomerController::class)->except(['create']);
        Route::resource('produk', ProductController::class)->except(['create']);
    });

    Route::prefix('produk-jadi')->name('produk-jadi.')->group(function () {
        Route::get('stok', [StokProdukJadiController::class, 'index'])->name('stok.index');
        Route::get('stok/{product}', [StokProdukJadiController::class, 'show'])->name('stok.show');
    });

    Route::get('keuangan/piutang', [PiutangController::class, 'index'])->name('keuangan.piutang.index');
    Route::post('keuangan/piutang/{receivable}/bayar', [PiutangController::class, 'bayar'])->name('keuangan.piutang.bayar');
    Route::get('keuangan/hutang', [HutangController::class, 'index'])->name('keuangan.hutang.index');
    Route::post('keuangan/hutang/{payable}/bayar', [HutangController::class, 'bayar'])->name('keuangan.hutang.bayar');

    Route::prefix('laporan-lama')->name('laporan.')->group(function () {
        Route::get('stok-krosok', [LaporanController::class, 'stokKrosok'])->name('stok-krosok');
        Route::get('produksi', [LaporanController::class, 'produksi'])->name('produksi');
        Route::get('stok-jadi', [LaporanController::class, 'stokJadi'])->name('stok-jadi');
        Route::get('penjualan', [LaporanController::class, 'penjualan'])->name('penjualan');
        Route::get('piutang-aging', [LaporanController::class, 'piutangAging'])->name('piutang-aging');
        Route::get('hutang', [LaporanController::class, 'hutang'])->name('hutang');
        Route::get('kas', [LaporanController::class, 'kas'])->name('kas');
    });
});
