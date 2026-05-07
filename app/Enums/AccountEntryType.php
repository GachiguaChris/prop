<?php

namespace App\Enums;

enum AccountEntryType: string
{
    case Debit  = 'debit';
    case Credit = 'credit';
}
