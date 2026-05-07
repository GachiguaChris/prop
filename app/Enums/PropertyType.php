<?php

namespace App\Enums;

enum PropertyType: string
{
    case Residential = 'residential';
    case Commercial  = 'commercial';
    case MixedUse    = 'mixed_use';
}
