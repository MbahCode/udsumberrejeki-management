<?php

namespace App\Enums;

enum StatusBayar: string
{
    case BELUM_DIBAYAR = 'belum_dibayar';
    case SEBAGIAN = 'sebagian';
    case LUNAS = 'lunas';
    case BELUM_LUNAS = 'belum_lunas';
}
