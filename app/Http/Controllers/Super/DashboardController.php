<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Reuse counts like admin dashboard
        $totalProducts = \App\Models\Product::count();
        $totalCustomers = User::whereHas('role', fn($q) => $q->where('name', 'Customer'))->count();
        $totalSalesFormatted = 'Rp' . number_format(\App\Models\Product::sum('price'), 0, ',', '.');

        // Roles and users for role management
        $roles = Role::orderBy('name')->get();
        $users = User::with('role')->orderBy('name')->get();

        return view('super.dashboard', compact('totalProducts', 'totalCustomers', 'totalSalesFormatted', 'roles', 'users'));
    }

    public function updateUserRole(Request $request, User $user)
    {
        $data = $request->validate([
            'role_id' => 'nullable|exists:roles,id',
        ]);

        $user->role_id = $data['role_id'] ?? null;
        $user->save();

        return redirect()->back()->with('status', 'Role updated for ' . $user->email);
    }
}
