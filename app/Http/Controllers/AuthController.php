<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Halaman register
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses register
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string|max:20',
            'password' => 'required|min:6|confirmed',
        ]);

        // ensure role name matches seeded Role ('Customer')
        $role = Role::where('name', 'Customer')->first();

        $user = User::create([
            'role_id' => $role?->id,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);
        // after register, send customers to the logged-in beranda page
        return redirect()->route('berandasesudahlogin.beranda');
    }

    // Proses login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // record last login time for user
            try {
                $user->last_login_at = now();
                $user->save();
            } catch (\Exception $e) {
                // ignore write errors silently
            }

            if ($user->role->name === 'Super Admin') {
                return redirect()->route('super.dashboard');
            } elseif ($user->role->name === 'Admin') {
                return redirect()->route('admin.dashboard');
            } else {
                // redirect customers/users to the logged-in beranda page
                return redirect()->route('berandasesudahlogin.beranda');
            }
        }

        return back()->withErrors(['email' => 'Email atau password salah']);
    }

    // Logout (invalidate session & regenerate CSRF token)
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidate the session and regenerate CSRF token for security
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
