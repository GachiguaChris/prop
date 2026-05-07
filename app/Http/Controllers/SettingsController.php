<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SettingsController extends Controller
{
    public function index()
    {
        $users = User::with('roles')
            ->where('tenant_id', auth()->user()->tenant_id)
            ->orderBy('name')->get();

        $roles = UserRole::cases();
        return view('settings.index', compact('users', 'roles'));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role'     => 'required|in:super_admin,org_admin,property_manager,maintenance_staff,accountant,renter_portal_user',
        ]);

        $user = User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password']),
            'tenant_id' => auth()->user()->tenant_id,
        ]);

        $user->syncRoles([$data['role']]);
        return back()->with('success', 'User created and role assigned.');
    }

    public function updateUserRole(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:super_admin,org_admin,property_manager,maintenance_staff,accountant,renter_portal_user',
        ]);

        $user->syncRoles([$request->role]);
        return back()->with('success', 'Role updated for ' . $user->name);
    }

    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        $user->delete();
        return back()->with('success', 'User removed.');
    }
}
