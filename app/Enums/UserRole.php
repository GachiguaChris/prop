<?php

namespace App\Enums;

enum UserRole: string
{
    case SuperAdmin        = 'super_admin';
    case OrgAdmin          = 'org_admin';
    case PropertyManager   = 'property_manager';
    case MaintenanceStaff  = 'maintenance_staff';
    case Accountant        = 'accountant';
    case RenterPortalUser  = 'renter_portal_user';
}
