<?php

namespace App\Http\Controllers;

use App\Enums\AccountCode;
use App\Enums\AccountEntryType;
use App\Models\AccountEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountingController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->get('month', now()->format('Y-m'));
        [$year, $mon] = explode('-', $month);

        $entries = AccountEntry::whereYear('recorded_at', $year)
            ->whereMonth('recorded_at', $mon)
            ->orderByDesc('recorded_at')
            ->paginate(30);

        // Balance by account code
        $balances = AccountEntry::select('account_code', 'type', DB::raw('SUM(amount_cents) as total'))
            ->groupBy('account_code', 'type')
            ->get()
            ->groupBy('account_code');

        // Monthly totals
        $monthlyCredits = AccountEntry::whereYear('recorded_at', $year)
            ->whereMonth('recorded_at', $mon)
            ->where('type', AccountEntryType::Credit)
            ->sum('amount_cents');

        $monthlyDebits = AccountEntry::whereYear('recorded_at', $year)
            ->whereMonth('recorded_at', $mon)
            ->where('type', AccountEntryType::Debit)
            ->sum('amount_cents');

        return view('accounting.index', compact('entries', 'balances', 'monthlyCredits', 'monthlyDebits', 'month'));
    }

    public function ledger()
    {
        $accounts = AccountEntry::select(
                'account_code',
                DB::raw("SUM(CASE WHEN type='credit' THEN amount_cents ELSE 0 END) as credits"),
                DB::raw("SUM(CASE WHEN type='debit'  THEN amount_cents ELSE 0 END) as debits")
            )
            ->groupBy('account_code')
            ->get()
            ->map(function ($row) {
                $row->balance = $row->credits - $row->debits;
                return $row;
            });

        $totalIncome  = $accounts->whereIn('account_code', ['RENT_INCOME'])->sum('balance');
        $totalExpense = $accounts->whereIn('account_code', ['MAINTENANCE_EXPENSE'])->sum(fn($r) => abs($r->balance));

        return view('accounting.ledger', compact('accounts', 'totalIncome', 'totalExpense'));
    }
}
