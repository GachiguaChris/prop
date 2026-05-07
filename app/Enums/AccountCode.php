<?php

namespace App\Enums;

enum AccountCode: string
{
    case RentIncome          = 'RENT_INCOME';
    case AccountsReceivable  = 'ACCOUNTS_RECEIVABLE';
    case SecurityDeposit     = 'SECURITY_DEPOSIT';
    case MaintenanceExpense  = 'MAINTENANCE_EXPENSE';
    case RefundPayable       = 'REFUND_PAYABLE';
}
