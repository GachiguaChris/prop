<?php

namespace App\Enums;

enum InspectionType: string
{
    case MoveIn   = 'move_in';
    case MoveOut  = 'move_out';
    case Periodic = 'periodic';
}
