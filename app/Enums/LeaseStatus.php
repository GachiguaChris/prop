<?php

namespace App\Enums;

enum LeaseStatus: string
{
    case Draft      = 'draft';
    case Active     = 'active';
    case Expired    = 'expired';
    case Terminated = 'terminated';
}
