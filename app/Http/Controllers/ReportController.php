<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Unit;
use App\Enums\UnitStatus;
use App\Enums\LeaseStatus;
use App\Enums\MaintenanceStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $year = request('year', now()->year);

        // Monthly revenue for the year
        $monthlyRevenue = Payment::selectRaw('MONTH(paid_at) as month, SUM(amount_cents) as total')
            ->whereYear('paid_at', $year)
            ->where('status', 'completed')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $revenueByMonth = collect(range(1, 12))->map(fn($m) => [
            'month' => date('M', mktime(0, 0, 0, $m, 1)),
            'total' => ($monthlyRevenue[$m] ?? 0) / 100,
        ]);

        // Occupancy
        $totalUnits    = Unit::count();
        $occupiedUnits = Unit::where('status', UnitStatus::Occupied)->count();
        $occupancyRate = $totalUnits > 0 ? round(($occupiedUnits / $totalUnits) * 100, 1) : 0;

        // Maintenance stats
        $maintenanceStats = MaintenanceRequest::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')->pluck('count', 'status');

        // Top paying renters
        $topRenters = Payment::with('lease.renterProfile')
            ->selectRaw('renter_profile_id, SUM(amount_cents) as total')
            ->where('status', 'completed')
            ->whereYear('paid_at', $year)
            ->groupBy('renter_profile_id')
            ->orderByDesc('total')
            ->limit(5)->get();

        $summary = [
            'total_revenue'    => Payment::where('status', 'completed')->whereYear('paid_at', $year)->sum('amount_cents') / 100,
            'total_properties' => Property::count(),
            'occupancy_rate'   => $occupancyRate,
            'active_leases'    => Lease::where('status', LeaseStatus::Active)->count(),
        ];

        return view('reports.index', compact('revenueByMonth', 'summary', 'maintenanceStats', 'topRenters', 'year'));
    }
}
