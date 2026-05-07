<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user')
            ->orderByDesc('created_at');

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }
        if ($request->filled('model')) {
            $query->where('model_type', 'like', '%' . $request->model . '%');
        }
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $logs  = $query->paginate(50)->withQueryString();
        $users = \App\Models\User::orderBy('name')->get(['id', 'name']);

        return view('audit.index', compact('logs', 'users'));
    }
}
