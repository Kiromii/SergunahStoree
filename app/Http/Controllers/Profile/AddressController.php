<?php

namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Address;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    // Show a simple addresses management page (demo using session storage)
    public function index(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            $addresses = $user->addresses()->orderByDesc('is_default')->get();
        } else {
            $addresses = collect($request->session()->get('user.addresses', []));
        }

        return view('profile.addresses', compact('addresses'));
    }

    // Store a new address into DB (requires auth) or session fallback
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:50',
            'line' => 'required|string|max:1000',
        ]);

        $user = Auth::user();
        if ($user) {
            // If user has no addresses, set first as default
            $isDefault = $user->addresses()->count() === 0;
            $user->addresses()->create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'line' => $data['line'],
                'is_default' => $isDefault,
            ]);
        } else {
            $addresses = $request->session()->get('user.addresses', []);
            $newId = ($addresses ? max(array_column($addresses, 'id')) : 0) + 1;
            $addresses[] = [
                'id' => $newId,
                'name' => $data['name'],
                'phone' => $data['phone'],
                'line' => $data['line'],
            ];
            $request->session()->put('user.addresses', $addresses);
        }

        $return = $request->input('return') ?? $request->query('return');
        if ($return) {
            // Redirect back to the provided return URL (checkout) after saving the address
            return redirect()->to($return)->with('success', 'Alamat tersimpan.');
        }

        return redirect()->route('profile.addresses')->with('success', 'Alamat tersimpan.');
    }
}
