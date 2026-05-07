<?php

namespace App\Http\Controllers;

use App\Models\Lease;
use App\Models\MaintenanceRequest;
use App\Models\Payment;
use App\Models\Property;
use App\Models\RenterProfile;
use App\Models\Unit;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q = trim($request->get('q', ''));

        if (strlen($q) < 2) {
            return view('search.results', ['q' => $q, 'results' => []]);
        }

        $results = [];

        // Properties
        Property::where('name', 'like', "%$q%")
            ->orWhere('address', 'like', "%$q%")
            ->orWhere('city', 'like', "%$q%")
            ->limit(5)->get()
            ->each(fn($p) => $results[] = [
                'type'  => 'Property',
                'icon'  => '🏠',
                'title' => $p->name,
                'sub'   => $p->city . ', ' . $p->country,
                'url'   => route('properties.show', $p),
            ]);

        // Units
        Unit::with('property')
            ->where('unit_number', 'like', "%$q%")
            ->orWhere('description', 'like', "%$q%")
            ->limit(5)->get()
            ->each(fn($u) => $results[] = [
                'type'  => 'Unit',
                'icon'  => '🚪',
                'title' => 'Unit ' . $u->unit_number,
                'sub'   => $u->property->name ?? '',
                'url'   => route('units.show', $u),
            ]);

        // Renters
        RenterProfile::where('first_name', 'like', "%$q%")
            ->orWhere('last_name', 'like', "%$q%")
            ->orWhere('email', 'like', "%$q%")
            ->orWhere('phone', 'like', "%$q%")
            ->orWhere('national_id', 'like', "%$q%")
            ->limit(5)->get()
            ->each(fn($r) => $results[] = [
                'type'  => 'Renter',
                'icon'  => '👤',
                'title' => $r->first_name . ' ' . $r->last_name,
                'sub'   => $r->email ?? $r->phone ?? '',
                'url'   => route('renters.show', $r),
            ]);

        // Payments by reference
        Payment::with('lease.renterProfile')
            ->where('gateway_reference', 'like', "%$q%")
            ->limit(5)->get()
            ->each(fn($p) => $results[] = [
                'type'  => 'Payment',
                'icon'  => '💳',
                'title' => 'Payment — ' . $p->gateway_reference,
                'sub'   => 'KES ' . number_format($p->amount_cents / 100),
                'url'   => route('payments.show', $p),
            ]);

        // Maintenance
        MaintenanceRequest::with('unit')
            ->where('title', 'like', "%$q%")
            ->orWhere('description', 'like', "%$q%")
            ->limit(5)->get()
            ->each(fn($m) => $results[] = [
                'type'  => 'Maintenance',
                'icon'  => '🔧',
                'title' => $m->title,
                'sub'   => 'Unit ' . ($m->unit->unit_number ?? ''),
                'url'   => route('maintenance.show', $m),
            ]);

        return view('search.results', compact('q', 'results'));
    }
}
