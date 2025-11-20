<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();
        return view('profile.show', compact('user'));
    }

    public function unlinkProvider(Request $request, string $provider)
    {
        $user = $request->user();

        // Only allow known providers
        $allowed = ['google', 'facebook'];
        if (!in_array($provider, $allowed)) {
            abort(404);
        }

        // Ensure the provider matches user's linked provider
        if ($user->provider_name !== $provider) {
            return redirect()->route('profile.show')->with('status', 'Provider tidak terhubung.');
        }

        // Prevent unlinking if user has no usable password (to avoid locking out)
        if (empty($user->password)) {
            return redirect()->route('profile.show')->with('status', 'Tidak dapat memutus tautan. Silakan atur password terlebih dahulu.');
        }

        $user->provider_name = null;
        $user->provider_id = null;
        $user->save();

        return redirect()->route('profile.show')->with('status', 'Akun ' . ucfirst($provider) . ' berhasil diputuskan.');
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|confirmed|min:6',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->save();

        return redirect()->route('profile.show')->with('status', 'Profil berhasil diperbarui.');
    }
}
