<?php

namespace App\Enums;

enum DocumentCategory: string
{
    case Lease          = 'lease';
    case Kyc            = 'kyc';
    case Inspection     = 'inspection';
    case Invoice        = 'invoice';
    case Correspondence = 'correspondence';
    case Other          = 'other';
}
