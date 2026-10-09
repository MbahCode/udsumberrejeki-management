<?php

namespace App\Enums;

enum MetodeBayar: string
{
    case TUNAI = 'tunai';
    case TRANSFER = 'transfer';
    case UTANG = 'utang';
    case CAMPURAN = 'campuran';
}
