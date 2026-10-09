<?php

namespace App\Enums;

enum PihakType: string
{
    case CUSTOMER = 'customer';
    case PETANI = 'petani';
    case SUPPLIER = 'supplier';
}
