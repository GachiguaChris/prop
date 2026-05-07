<?php

namespace App\Enums;

enum UnitStatus: string
{
    case Vacant           = 'vacant';
    case Occupied         = 'occupied';
    case UnderMaintenance = 'under_maintenance';
}
