<?php

namespace App\Enums;

enum MaintenanceStatus: string
{
    case Open               = 'open';
    case Assigned           = 'assigned';
    case InProgress         = 'in_progress';
    case PendingInspection  = 'pending_inspection';
    case Closed             = 'closed';
    case Reopened           = 'reopened';
}
