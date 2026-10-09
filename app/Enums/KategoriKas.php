<?php

namespace App\Enums;

enum KategoriKas: string
{
    case PELUNASAN_PIUTANG = 'pelunasan_piutang';
    case PELUNASAN_HUTANG = 'pelunasan_hutang';
    case PEMBELIAN_KROSOK = 'pembelian_krosok';
    case PENJUALAN_TUNAI = 'penjualan_tunai';
    case PENJUALAN_TRANSFER = 'penjualan_transfer';
    case OPERASIONAL = 'operasional';
    case LAIN_LAIN = 'lain_lain';
}
