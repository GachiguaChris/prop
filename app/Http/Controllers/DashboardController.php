<?php

namespace App\Http\Controllers;

use App\Enums\LeaseStatus;
use App\Enums\MaintenanceStatus;
use App\Enums\UnitStatus;
use App\Enums\UserRole;
use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\RenterProfile;
use App\Models\Unit;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Determine role — check from most privileged to least
        if ($user->hasRole(UserRole::SuperAdmin->value) || $user->hasRole(UserRole::OrgAdmin->value)) {
            return $this->adminDashboard();
        }

        if ($user->hasRole(UserRole::PropertyManager->value)) {
            return $this->managerDashboard();
        }

        if ($user->hasRole(UserRole::Accountant->value)) {
            return $this->accountantDashboard();
        }

        if ($user->hasRole(UserRole::MaintenanceStaff->value)) {
            return $this->maintenanceDashboard();
        }

        if ($user->hasRole(UserRole::RenterPortalUser->value)) {
            return $this->renterDashboard();
        }

        // Fallback — no role assigned yet, show admin view
        return $this->adminDashboard();
    }

    private function adminDashboard()
    {
        $stats = [
            'properties'       => Property::count(),
            'units'            => Unit::count(),
            'vacant_units'     => Unit::where('status', UnitStatus::Vacant)->count(),
            'occupied_units'   => Unit::where('status', UnitStatus::Occupied)->count(),
            'active_leases'    => Lease::where('status', LeaseStatus::Active)->count(),
            'open_maintenance' => MaintenanceRequest::where('status', '!=', MaintenanceStatus::Closed->value)->count(),
            'monthly_revenue'  => Payment::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('amount_cents') / 100,
            'total_renters'    => RenterProfile::count(),
        ];

        $recentPayments  = Payment::with('lease.renterProfile')->latest()->limit(6)->get();
        $openMaintenance = MaintenanceRequest::with('unit.property')->where('status', '!=', MaintenanceStatus::Closed->value)->latest()->limit(5)->get();
        $recentLeases    = Lease::with('unit.property', 'renterProfile')->latest()->limit(5)->get();

        return view('dashboard.admin', compact('stats', 'recentPayments', 'openMaintenance', 'recentLeases'));
    }

    private function managerDashboard()
    {
        $stats = [
            'properties'       => Property::count(),
            'units'            => Unit::count(),
            'vacant_units'     => Unit::where('status', UnitStatus::Vacant)->count(),
            'active_leases'    => Lease::where('status', LeaseStatus::Active)->count(),
            'expiring_leases'  => Lease::where('status', LeaseStatus::Active)->where('ends_at', '<=', now()->addDays(30))->count(),
            'open_maintenance' => MaintenanceRequest::where('status', '!=', MaintenanceStatus::Closed->value)->count(),
        ];

        $vacantUnits     = Unit::with('property')->where('status', UnitStatus::Vacant)->limit(5)->get();
        $expiringLeases  = Lease::with('unit.property', 'renterProfile')->where('status', LeaseStatus::Active)->where('ends_at', '<=', now()->addDays(30))->orderBy('ends_at')->limit(5)->get();
        $openMaintenance = MaintenanceRequest::with('unit.property')->where('status', '!=', MaintenanceStatus::Closed->value)->latest()->limit(5)->get();

        return view('dashboard.manager', compact('stats', 'vacantUnits', 'expiringLeases', 'openMaintenance'));
    }

    private function accountantDashboard()
    {
        $stats = [
            'monthly_revenue'    => Payment::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('amount_cents') / 100,
            'yearly_revenue'     => Payment::whereYear('created_at', now()->year)->sum('amount_cents') / 100,
            'pending_invoices'   => \App\Models\Invoice::where('paid_cents', '<', \Illuminate\Support\Facades\DB::raw('amount_cents'))->count(),
            'total_payments'     => Payment::whereMonth('created_at', now()->month)->count(),
        ];

        $recentPayments = Payment::with('lease.renterProfile', 'lease.unit')->latest()->limit(10)->get();
        $pendingInvoices = \App\Models\Invoice::with('lease.renterProfile', 'lease.unit')
            ->whereColumn('paid_cents', '<', 'amount_cents')
            ->latest()->limit(5)->get();

        return view('dashboard.accountant', compact('stats', 'recentPayments', 'pendingInvoices'));
    }

    private function maintenanceDashboard()
    {
        $stats = [
            'open'               => MaintenanceRequest::where('status', MaintenanceStatus::Open->value)->count(),
            'assigned'           => MaintenanceRequest::where('status', MaintenanceStatus::Assigned->value)->count(),
            'in_progress'        => MaintenanceRequest::where('status', MaintenanceStatus::InProgress->value)->count(),
            'closed_this_month'  => MaintenanceRequest::where('status', MaintenanceStatus::Closed->value)->whereMonth('updated_at', now()->month)->count(),
        ];

        $requests = MaintenanceRequest::with('unit.property')
            ->where('status', '!=', MaintenanceStatus::Closed->value)
            ->orderByRaw("FIELD(status, 'open', 'assigned', 'in_progress', 'pending_inspection', 'reopened')")
            ->latest()->get();

        return view('dashboard.maintenance', compact('stats', 'requests'));
    }

    private function renterDashboard()
    {
        $user    = auth()->user();
        $profile = RenterProfile::where('user_id', $user->id)->first();

        $activeLease      = $profile ? Lease::with('unit.property')->where('renter_profile_id', $profile->id)->where('status', LeaseStatus::Active)->first() : null;
        $recentPayments   = $profile ? Payment::where('renter_profile_id', $profile->id)->latest()->limit(5)->get() : collect();
        $myMaintenance    = $profile ? MaintenanceRequest::with('unit')->where('renter_profile_id', $profile->id)->latest()->limit(5)->get() : collect();

        return view('dashboard.renter', compact('profile', 'activeLease', 'recentPayments', 'myMaintenance'));
    }
}
